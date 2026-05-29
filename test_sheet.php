<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$raw = app(\App\Services\GoogleSheetService::class)->getProduksiRaw();
$pks = [];
foreach ($raw as $idx => $r) {
    if (isset($r[1]) && strpos($r[1], 'PKS ') === 0) {
        $pks[] = ['row' => $idx, 'name' => $r[1]];
    }
}
print_r($pks);
