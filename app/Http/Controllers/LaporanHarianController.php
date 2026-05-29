<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanHarianController extends Controller
{
    public function __construct(private GoogleSheetService $sheetService) {}

    /**
     * Tampilkan form pilih tanggal & laporan hari ini
     */
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));

        try {
            $data = $this->sheetService->getLaporanHarian($tanggal);
        } catch (\Exception $e) {
            $data = [
                'tanggal'       => $tanggal,
                'tanggal_label' => Carbon::parse($tanggal)->locale('id')->isoFormat('D MMMM YYYY'),
                'distribusi'    => [],
                'produksi'      => [],
                'synced_at'     => null,
                'error'         => $e->getMessage(),
            ];
        }

        $availableDates = $this->sheetService->getAvailableDates();

        return view('laporan.harian.index', compact('data', 'tanggal', 'availableDates'));
    }

    /**
     * Sync manual dari Google Sheets
     */
    public function sync(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));

        try {
            $this->sheetService->getLaporanHarian($tanggal, true);
            return redirect()->route('laporan.harian', ['tanggal' => $tanggal])
                ->with('success', 'Data berhasil disinkronisasi dari Google Sheets.');
        } catch (\Exception $e) {
            return redirect()->route('laporan.harian', ['tanggal' => $tanggal])
                ->with('error', 'Gagal sinkronisasi: ' . $e->getMessage());
        }
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $data    = $this->sheetService->getLaporanHarian($tanggal);

        $pdf = Pdf::loadView('laporan.harian.pdf', compact('data'))
            ->setPaper('a3', 'landscape')
            ->setOptions([
                'dpi'                  => 150,
                'defaultFont'          => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'isPhpEnabled'         => true,
            ]);

        $filename = 'Laporan_Harian_PKS_' . Carbon::parse($tanggal)->format('d-m-Y') . '.pdf';
        
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        
        return $pdf->stream($filename);
    }

    /**
     * Export Excel menggunakan PhpSpreadsheet
     */
    public function exportExcel(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $data    = $this->sheetService->getLaporanHarian($tanggal);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Harian PKS');

        // Title
        $sheet->setCellValue('A1', 'LAPORAN HARIAN PKS');
        $sheet->setCellValue('A2', $data['tanggal_label']);
        $sheet->mergeCells('A1:N1');
        $sheet->mergeCells('A2:N2');

        // Headers
        $headers = [
            'Distrik', 'PKS', 'Sisa Awal', 'Kebun Sendiri', 'Pihak III', 'Jumlah TBS',
            'Diolah Hari Ini', 'Sisa Akhir', 'Rendemen RKAP MS', 'Rendemen RKAP IS',
            'Rendemen Real MS', 'Rendemen Real IS', 'ALB Stock', 'Jam Olah',
            'Utilitas (%)', 'Utilitas s/d Hari ini', 'Keterangan'
        ];

        $col = 1;
        foreach ($headers as $header) {
            $colStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $sheet->setCellValue($colStr . '4', $header);
            $col++;
        }

        // Data rows
        $rowNum = 5;
        foreach ($data['distribusi'] as $row) {
            $sheet->setCellValue('A' . $rowNum, $row['distrik']);
            $sheet->setCellValue('B' . $rowNum, $row['pks']);
            $colV = 3;
            foreach ($row['values'] as $val) {
                $colStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colV);
                $sheet->setCellValue($colStr . $rowNum, $val);
                $colV++;
            }
            $rowNum++;
        }

        // Auto size columns
        foreach (range(1, 17) as $i) {
            $colStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colStr)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $filename = 'Laporan_Harian_PKS_' . Carbon::parse($tanggal)->format('d-m-Y') . '.xlsx';

        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
