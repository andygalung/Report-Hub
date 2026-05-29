<?php

namespace App\Services;

use App\Models\SheetCache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetService
{
    private string $sheetId;
    private string $produksiGid;
    private string $distribusiGid;
    private int $cacheTtlMinutes = 30;

    private const NUMERIC_KEYS = [
        'Sisa Awal', 'Kebun Sendiri', 'Pihak III', 'Jumlah',
        'Diolah Hari Ini', 'Sisa Akhir',
    ];

    private const SUB_URAAN = [
        'Kebun Sendiri', 'Pihak - III', 'Jumlah', 'Storage 1', 'Storage 2', 'Storage 3', 'Storage 4',
        'ALB', 'Kadar Air', 'Kadar Kotoran', 'Nut dan Inti Mentah', 'Inti Siap Kirim',
        'Minyak Sawit', 'Inti Sawit', 'Kadar Air Minyak Sawit', 'Kadar Kotoran Minyak Sawit',
        'Kadar Air Inti Sawit', 'Kadar Kotoran Inti Sawit', 'Jam Efektif', 'Jam Stagnasi',
        'Fiber', 'Cangkang',
    ];

    public function __construct()
    {
        $this->sheetId       = config('services.google_sheet.id');
        $this->produksiGid   = config('services.google_sheet.produksi_gid');
        $this->distribusiGid = config('services.google_sheet.distribusi_gid');
    }

    private function csvUrl(string $gid): string
    {
        return "https://docs.google.com/spreadsheets/d/{$this->sheetId}/export?format=csv&gid={$gid}";
    }

    private function fetchCsv(string $gid, string $sheetName, bool $forceRefresh = false): array
    {
        if (!$forceRefresh) {
            $cache = SheetCache::where('sheet_id', $this->sheetId)
                ->where('gid', $gid)
                ->where('synced_at', '>=', Carbon::now()->subMinutes($this->cacheTtlMinutes))
                ->first();

            if ($cache) {
                return json_decode($cache->data_json, true) ?? [];
            }
        }

        try {
            $response = Http::timeout(30)->get($this->csvUrl($gid));

            if (!$response->successful()) {
                Log::error("GoogleSheetService: Failed to fetch sheet GID={$gid}, status=" . $response->status());
                $staleCache = SheetCache::where('sheet_id', $this->sheetId)->where('gid', $gid)->latest('synced_at')->first();
                return $staleCache ? json_decode($staleCache->data_json, true) : [];
            }

            $rows = $this->parseCsv($response->body());

            SheetCache::updateOrCreate(
                ['sheet_id' => $this->sheetId, 'gid' => $gid],
                [
                    'sheet_name' => $sheetName,
                    'data_json'  => json_encode($rows),
                    'synced_at'  => Carbon::now(),
                ]
            );

            return $rows;
        } catch (\Exception $e) {
            Log::error("GoogleSheetService: Exception fetching GID={$gid}: " . $e->getMessage());
            $staleCache = SheetCache::where('sheet_id', $this->sheetId)->where('gid', $gid)->latest('synced_at')->first();
            return $staleCache ? json_decode($staleCache->data_json, true) : [];
        }
    }

    private function parseCsv(string $csv): array
    {
        $rows  = [];
        $lines = explode("\n", str_replace("\r\n", "\n", str_replace("\r", "\n", $csv)));
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $rows[] = str_getcsv($line);
        }
        return $rows;
    }

    public function getProduksiRaw(bool $forceRefresh = false): array
    {
        return $this->fetchCsv($this->produksiGid, '01. PRODUKSI', $forceRefresh);
    }

    public function getLastSyncTime(): ?Carbon
    {
        $cache = SheetCache::where('sheet_id', $this->sheetId)
            ->orderBy('synced_at', 'desc')
            ->first();

        return $cache ? $cache->synced_at : null;
    }

    public function getAvailableDates(): array
    {
        $rows = $this->getProduksiRaw();
        if (empty($rows) || empty($rows[3])) {
            return $this->fallbackDates();
        }

        $dates = [];
        $year  = (int) Carbon::now()->format('Y');
        $month = (int) Carbon::now()->format('m');

        for ($col = 4; $col < count($rows[3]); $col++) {
            $day = (int) trim($rows[3][$col] ?? '');
            if ($day < 1 || $day > 31) {
                continue;
            }
            try {
                $dates[] = Carbon::create($year, $month, $day)->format('Y-m-d');
            } catch (\Exception) {
                continue;
            }
        }

        return array_reverse(array_unique($dates));
    }

    private function fallbackDates(): array
    {
        $dates = [];
        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now();
        while ($start <= $end) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }
        return array_reverse($dates);
    }

    public function getLaporanHarian(string $tanggal, bool $forceRefresh = false): array
    {
        $produksiRows  = $this->getProduksiRaw($forceRefresh);
        $tanggalCarbon = Carbon::parse($tanggal);
        $dayNum        = (int) $tanggalCarbon->format('j');

        $allPksData = $this->parseAllPksData($produksiRows, $dayNum);
        $built      = $this->buildLaporanRows($allPksData, $dayNum, $produksiRows);

        return [
            'tanggal'       => $tanggal,
            'tanggal_label' => $tanggalCarbon->locale('id')->isoFormat('D MMMM YYYY'),
            'bulan'         => $tanggalCarbon->locale('id')->isoFormat('MMMM YYYY'),
            'day_num'       => $dayNum,
            'distribusi'    => $built['distribusi'],
            'pabrik'        => $built['pabrik'],
            'produksi'      => [],
            'synced_at'     => $this->getLastSyncTime(),
        ];
    }

    private function parseAllPksData(array $rows, int $dayNum): array
    {
        if (empty($rows)) {
            return [];
        }

        $colIndex    = $dayNum + 3;
        $allData     = [];
        $currentPks  = null;
        $currentCategory = '';

        foreach ($rows as $r) {
            if (isset($r[1]) && str_starts_with($r[1], 'PKS ')) {
                $currentPks      = trim($r[1]);
                $allData[$currentPks] = [];
                $currentCategory = '';
                continue;
            }

            if (!$currentPks) {
                continue;
            }

            $uraian = trim($r[2] ?? '');
            if ($uraian === '' && trim($r[4] ?? '') === '') {
                continue;
            }

            if ($uraian !== '' && !in_array($uraian, self::SUB_URAAN, true)) {
                $currentCategory = $uraian;
            }

            if ($uraian === '') {
                continue;
            }

            $key = in_array($uraian, self::SUB_URAAN, true)
                ? $currentCategory . ' - ' . $uraian
                : $uraian;

            $val = trim($r[$colIndex] ?? '');
            if ($val !== '' && $val !== '-') {
                $allData[$currentPks][$key] = $val;
            }
        }

        return $allData;
    }

    private function buildLaporanRows(array $allPksData, int $dayNum, array $produksiRows): array
    {
        $structure  = config('laporan_pks.structure', []);
        $pksMap     = config('laporan_pks.pks_map', []);
        $composite  = config('laporan_pks.composite', []);
        $rowByCode  = [];

        $distribusi = [];

        foreach ($structure as $distrik => $pksList) {
            $groupCount = count($pksList) + 1;

            foreach ($pksList as $idx => $code) {
                $values = $this->resolveRowValues($code, $pksMap, $composite, $allPksData, $dayNum, $produksiRows);
                $rowByCode[$code] = $values;

                $distribusi[] = [
                    'distrik'         => $idx === 0 ? $distrik : '',
                    'distrik_rowspan' => $idx === 0 ? $groupCount : 0,
                    'pks'             => $code,
                    'is_total'        => false,
                    'row_style'       => null,
                    'values'          => $values,
                ];
            }

            $totalValues = $this->aggregateValues(array_map(fn ($c) => $rowByCode[$c] ?? $this->emptyValues(), $pksList));
            $distribusi[] = [
                'distrik'         => '',
                'distrik_rowspan' => 0,
                'pks'             => "TOTAL {$distrik}",
                'is_total'        => true,
                'row_style'       => 'district',
                'values'          => $totalValues,
            ];
        }

        foreach (config('laporan_pks.summary_rows', []) as $summary) {
            $sources = $this->resolveSummarySources($summary, $rowByCode, $structure);
            $distribusi[] = [
                'distrik'         => '',
                'distrik_rowspan' => 0,
                'pks'             => $summary['label'],
                'is_total'        => true,
                'row_style'       => $summary['style'] ?? 'yellow',
                'values'          => $this->aggregateValues($sources, $summary['field'] ?? null),
            ];
        }

        return [
            'distribusi' => $distribusi,
            'pabrik'     => $this->buildPabrikSection(),
        ];
    }

    private function resolveRowValues(
        string $code,
        array $pksMap,
        array $composite,
        array $allPksData,
        int $dayNum,
        array $produksiRows
    ): array {
        if (isset($composite[$code])) {
            $parts = [];
            foreach ($composite[$code] as $partCode) {
                $sheet = $pksMap[$partCode] ?? null;
                if ($sheet && isset($allPksData[$sheet])) {
                    $parts[] = $this->mapPksToValues($allPksData[$sheet], $partCode, $dayNum, $produksiRows, $sheet);
                }
            }
            if (count($parts) > 0) {
                return $this->aggregateValues($parts);
            }
            return $this->emptyValues();
        }

        $sheetName = $pksMap[$code] ?? null;
        if ($sheetName && isset($allPksData[$sheetName])) {
            return $this->mapPksToValues($allPksData[$sheetName], $code, $dayNum, $produksiRows, $sheetName);
        }

        return $this->emptyValues();
    }

    private function mapPksToValues(array $d, string $code, int $dayNum, array $produksiRows, string $sheetName): array
    {
        $jamHariIni = $this->parseNumber($d['JAM OLAH - Jam Efektif'] ?? null);
        $jamSd      = $this->jamOlahSdHariIni($produksiRows, $sheetName, $dayNum);
        $maxJam     = (int) config('laporan_pks.jam_olah_maks', 24);

        $utilitas   = $jamHariIni !== null ? $this->formatPercent(($jamHariIni / $maxJam) * 100) : '-';
        $utilitasSd = $jamSd !== null ? $this->formatPercent(($jamSd / ($dayNum * $maxJam)) * 100) : '-';

        $rkap = config("laporan_pks.rkap.{$code}", config('laporan_pks.rkap.default', []));

        return [
            'Sisa Awal'            => $this->formatTon($d['SISA TBS AWAL'] ?? null),
            'Kebun Sendiri'        => $this->formatTon($d['TBS DITERIMA - Kebun Sendiri'] ?? null),
            'Pihak III'            => $this->formatTon($d['TBS DITERIMA - Pihak - III'] ?? null),
            'Jumlah'               => $this->formatTon($d['TBS DITERIMA - Jumlah'] ?? null),
            'Diolah Hari Ini'      => $this->formatTon($d['TBS DIOLAH - Jumlah'] ?? null),
            'Sisa Akhir'           => $this->formatTon($d['SISA TBS AKHIR'] ?? null),
            'RKAP MS'              => $rkap['ms'] ?? '-',
            'RKAP IS'              => $rkap['is'] ?? '-',
            'Real MS'              => $this->formatPercent($d['RENDEMEN MINYAK SAWIT - Kebun Sendiri'] ?? null),
            'Real IS'              => $this->formatPercent($d['RENDEMEN INTI SAWIT - Kebun Sendiri'] ?? null),
            'ALB Stock'            => $this->formatPercent($d['RATA-RATA MUTU PERSEDIAAN MINYAK SAWIT - ALB'] ?? null),
            'Jam Olah'             => $jamHariIni !== null ? $this->formatNumber($jamHariIni, 0) : '-',
            'Utilitas'             => $utilitas,
            'Utilitas s/d Hari ini'=> $utilitasSd,
            'Keterangan'           => $d['KENDALA'] ?? '-',
        ];
    }

    private function emptyValues(): array
    {
        return [
            'Sisa Awal' => '-', 'Kebun Sendiri' => '-', 'Pihak III' => '-', 'Jumlah' => '-',
            'Diolah Hari Ini' => '-', 'Sisa Akhir' => '-', 'RKAP MS' => '-', 'RKAP IS' => '-',
            'Real MS' => '-', 'Real IS' => '-', 'ALB Stock' => '-', 'Jam Olah' => '-',
            'Utilitas' => '-', 'Utilitas s/d Hari ini' => '-', 'Keterangan' => '-',
        ];
    }

    private function resolveSummarySources(array $summary, array $rowByCode, array $structure): array
    {
        $sources = [];

        if (!empty($summary['codes'])) {
            foreach ($summary['codes'] as $code) {
                if (isset($rowByCode[$code])) {
                    $sources[] = $rowByCode[$code];
                }
            }
            return $sources;
        }

        $distriks = $summary['distriks'] ?? [];
        $exclude  = $summary['exclude_distriks'] ?? [];

        foreach ($structure as $distrik => $codes) {
            if (!empty($distriks) && !in_array($distrik, $distriks, true)) {
                continue;
            }
            if (in_array($distrik, $exclude, true)) {
                continue;
            }
            foreach ($codes as $code) {
                if (isset($rowByCode[$code])) {
                    $sources[] = $rowByCode[$code];
                }
            }
        }

        return $sources;
    }

    private function aggregateValues(array $rows, ?string $singleField = null): array
    {
        if (empty($rows)) {
            return $this->emptyValues();
        }

        if ($singleField !== null) {
            $sum = 0;
            $has = false;
            foreach ($rows as $row) {
                $n = $this->parseNumber($row[$singleField] ?? null);
                if ($n !== null) {
                    $sum += $n;
                    $has = true;
                }
            }
            $out = $this->emptyValues();
            $out[$singleField] = $has ? $this->formatTon($sum) : '-';
            return $out;
        }

        $result = $this->emptyValues();

        foreach (self::NUMERIC_KEYS as $key) {
            $sum = 0;
            $has = false;
            foreach ($rows as $row) {
                $n = $this->parseNumber($row[$key] ?? null);
                if ($n !== null) {
                    $sum += $n;
                    $has = true;
                }
            }
            $result[$key] = $has ? $this->formatTon($sum) : '-';
        }

        $result['Real MS'] = $this->weightedRendemen($rows, 'Real MS', 'Diolah Hari Ini');
        $result['Real IS'] = $this->weightedRendemen($rows, 'Real IS', 'Diolah Hari Ini');
        $result['ALB Stock'] = $this->averageField($rows, 'ALB Stock');
        $result['Jam Olah'] = $this->sumField($rows, 'Jam Olah', 0);
        $result['Utilitas'] = $this->averageField($rows, 'Utilitas');
        $result['Utilitas s/d Hari ini'] = $this->averageField($rows, 'Utilitas s/d Hari ini');
        $result['RKAP MS'] = '-';
        $result['RKAP IS'] = '-';
        $result['Keterangan'] = '';

        return $result;
    }

    private function weightedRendemen(array $rows, string $field, string $weightField): string
    {
        $weighted = 0;
        $totalW   = 0;
        foreach ($rows as $row) {
            $r = $this->parseNumber($row[$field] ?? null);
            $w = $this->parseNumber($row[$weightField] ?? null);
            if ($r !== null && $w !== null && $w > 0) {
                $weighted += $r * $w;
                $totalW += $w;
            }
        }
        return $totalW > 0 ? $this->formatPercent($weighted / $totalW) : '-';
    }

    private function averageField(array $rows, string $field): string
    {
        $vals = [];
        foreach ($rows as $row) {
            $n = $this->parseNumber($row[$field] ?? null);
            if ($n !== null) {
                $vals[] = $n;
            }
        }
        return count($vals) > 0 ? $this->formatPercent(array_sum($vals) / count($vals)) : '-';
    }

    private function sumField(array $rows, string $field, int $decimals): string
    {
        $sum = 0;
        $has = false;
        foreach ($rows as $row) {
            $n = $this->parseNumber($row[$field] ?? null);
            if ($n !== null) {
                $sum += $n;
                $has = true;
            }
        }
        return $has ? $this->formatNumber($sum, $decimals) : '-';
    }

    private function jamOlahSdHariIni(array $rows, string $sheetName, int $dayNum): ?float
    {
        $inBlock = false;
        $total   = 0;

        foreach ($rows as $r) {
            if (isset($r[1]) && str_starts_with($r[1], 'PKS ')) {
                $inBlock = (trim($r[1]) === $sheetName);
                continue;
            }
            if (!$inBlock) {
                continue;
            }
            $uraian = trim($r[2] ?? '');
            if ($uraian === 'JAM OLAH') {
                continue;
            }
            if ($uraian === 'Jam Efektif') {
                for ($day = 1; $day <= $dayNum; $day++) {
                    $col = $day + 3;
                    $n   = $this->parseNumber(trim($r[$col] ?? ''));
                    if ($n !== null) {
                        $total += $n;
                    }
                }
                return $total > 0 ? $total : null;
            }
        }

        return null;
    }

    private function buildPabrikSection(): array
    {
        $config = config('laporan_pks.pabrik', []);
        $rows   = [];

        foreach ($config['rows'] ?? [] as $item) {
            $rows[] = [
                'pabrik'    => $item['pabrik'],
                'subtitle'  => $item['subtitle'] ?? '',
                'values'    => [
                    'Sisa Inti Awal' => '-',
                    'Diterima'       => '-',
                    'Jumlah'         => '-',
                    'Diolah'         => '-',
                    'Sisa Akhir'     => '-',
                    'PKO'            => '-',
                    'PKM'            => '-',
                    'ALB Stock'      => '-',
                    'Jam Olah'       => '-',
                    'Utilitas'       => '-',
                    'Keterangan'     => '-',
                ],
            ];
        }

        return $rows;
    }

    private function parseNumber(?string $value): ?float
    {
        if ($value === null || $value === '' || $value === '-') {
            return null;
        }

        $v = trim($value);
        $v = str_replace([' ', '%'], '', $v);

        if (preg_match('/^#/', $v)) {
            return null;
        }

        if (str_contains($v, ',') && str_contains($v, '.')) {
            $v = str_replace('.', '', $v);
            $v = str_replace(',', '.', $v);
        } elseif (str_contains($v, ',')) {
            $v = str_replace(',', '.', $v);
        } else {
            $parts = explode('.', $v);
            if (count($parts) > 2) {
                $last = array_pop($parts);
                $v    = implode('', $parts) . '.' . $last;
            }
        }

        return is_numeric($v) ? (float) $v : null;
    }

    private function formatTon($value): string
    {
        $n = is_numeric($value) ? (float) $value : $this->parseNumber((string) $value);
        if ($n === null) {
            return '-';
        }
        return $this->formatNumber($n, 3);
    }

    private function formatPercent($value): string
    {
        $n = is_numeric($value) ? (float) $value : $this->parseNumber((string) $value);
        if ($n === null) {
            return '-';
        }
        return $this->formatNumber($n, 2);
    }

    private function formatNumber(float $n, int $decimals): string
    {
        return number_format($n, $decimals, ',', '.');
    }
}
