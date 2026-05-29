<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$data = app(\App\Services\GoogleSheetService::class)->getLaporanHarian('2026-05-11');
foreach ($data['distribusi'] as $row) {
    if ($row['pks'] !== 'TOTAL' && $row['values']['Sisa Awal'] !== '-') {
        echo str_pad($row['pks'], 10) . " | Sisa Awal: " . $row['values']['Sisa Awal'] . "\n";
    }
}
