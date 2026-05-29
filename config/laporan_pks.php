<?php

/**
 * Struktur laporan harian PKS (sesuai template Excel).
 * RKAP dapat diisi per kode PKS; jika kosong ditampilkan "-".
 */
return [

    'structure' => [
        '1GLS' => ['1PSD', '1KSM', '1KBT', '1PTO', '1PSB', '1PAT', '1PAR'],
        '1GLB' => ['1PSS', '1PAS', '2KMP Reg II'],
        '1GSH' => ['1PSL', '2SKO Reg II'],
        '1GS1' => ['1PSE (Inc.KINRA)', '2GUB Reg II', '2TIU Reg II'],
        '1GS2' => ['1PRB', '1DAT', '1PHP'],
        'REG2' => ['2BAJ', '2PUR', '2BER', '2ADO', '2TIN', '2PM', '2SAL (1DAT)'],
        '1DMT' => ['KSO 1PSM', 'KSO 1KSM + 1KBT'],
        '1DJB' => ['1PKE', '1PCI'],
    ],

    'pks_map' => [
        '1PSD' => 'PKS SEI DAUN (PSDAN)',
        '1PTO' => 'PKS TORGAMBA (PTORA)',
        '1PSB' => 'PKS SEI BARUHUR (PSBAR)',
        '1PAT' => 'PKS AEK TOROP (PATOR)',
        '1PAR' => 'PKS AEK RASO (PPARO)',
        '1PSS' => 'PKS SISUMUT (PSSUT)',
        '1PAS' => 'PKS AEK NABARA SELATAN (PARAS)',
        '1PSL' => 'PKS SEI SILAU (PSSIL)',
        '1KSM' => 'PKS SEI MANGKEI (PSMKI)',
        '1PRB' => 'PKS RAMBUTAN (PRBTN)',
        '1PHP' => 'PKS HAPESONG (PHPSG)',
        '1PKE' => 'PKS KERTAJAYA (PKEJA)',
        '1PCI' => 'PKS CIKASUNGKA (PCIKA)',
        'KSO 1PSM' => 'PKS SEI MERANTI (PSMTI)',
    ],

    /** Baris gabungan: nilai dijumlahkan dari sumber */
    'composite' => [
        'KSO 1KSM + 1KBT' => ['1KSM'],
        '1PSE (Inc.KINRA)' => [],
    ],

    'rkap' => [
        'default' => ['ms' => null, 'is' => null],
    ],

    'summary_rows' => [
        [
            'label' => 'TOTAL OLAH TBS REG I DI REG II',
            'style' => 'green',
            'codes' => ['2KMP Reg II', '2SKO Reg II', '2GUB Reg II', '2TIU Reg II'],
        ],
        [
            'label' => 'TOTAL OLAH TBS REG I DI REG II + 1DAT',
            'style' => 'green',
            'codes' => ['2KMP Reg II', '2SKO Reg II', '2GUB Reg II', '2TIU Reg II', '1DAT'],
        ],
        [
            'label' => 'REG I + KSO 1DMT',
            'style' => 'yellow',
            'distriks' => ['1GLS', '1GLB', '1GSH', '1GS1', '1GS2', '1DMT'],
        ],
        [
            'label' => 'Kebun Sendiri + KINRA',
            'style' => 'yellow',
            'field' => 'Kebun Sendiri',
            'distriks' => ['1GLS', '1GLB', '1GSH', '1GS1', '1GS2', '1DMT', '1DJB'],
        ],
        [
            'label' => 'TITIP OLAH DI REG II',
            'style' => 'orange',
            'codes' => ['2KMP Reg II', '2SKO Reg II', '2GUB Reg II', '2TIU Reg II'],
        ],
        [
            'label' => 'Total Kebun Sendiri Reg I',
            'style' => 'yellow',
            'field' => 'Kebun Sendiri',
            'exclude_distriks' => ['REG2'],
        ],
        [
            'label' => 'TOTAL REGIONAL II',
            'style' => 'green',
            'distriks' => ['REG2'],
        ],
        [
            'label' => 'TOTAL 1DAT',
            'style' => 'orange',
            'codes' => ['1DAT'],
        ],
    ],

    'pabrik' => [
        'headers' => ['Pabrik', 'Sisa Inti Awal', 'Diterima', 'Jumlah', 'Diolah', 'Sisa Akhir', 'PKO', 'PKM', 'ALB Stock (%)', 'Jam Olah', 'Utilitas', 'Keterangan'],
        'rows' => [
            [
                'pabrik' => '1PKO',
                'subtitle' => 'PTPN IV REGIONAL I',
                'sheet' => null,
            ],
        ],
    ],

    'jam_olah_maks' => 24,
];
