<?php

namespace Database\Seeders;

use App\Models\LaporanSheet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@reporthub.local'],
            [
                'name'      => 'Administrator',
                'password'  => Hash::make('admin123'),
                'role'      => 'admin',
                'unit'      => null,
                'is_active' => true,
            ]
        );

        // Demo teppol user
        User::updateOrCreate(
            ['email' => 'teppol@reporthub.local'],
            [
                'name'      => 'User Teppol',
                'password'  => Hash::make('teppol123'),
                'role'      => 'teppol',
                'unit'      => 'Regional I',
                'is_active' => true,
            ]
        );

        // Laporan Harian PKS
        LaporanSheet::updateOrCreate(
            ['kode' => 'laporan-harian-pks'],
            [
                'nama'                 => 'Laporan Harian PKS',
                'sheet_id'             => env('GOOGLE_SHEET_ID', '1KheV0fYqQhnOH8IEZaO6OC3CVfJpCRPKuVtk4SPNDp4'),
                'sheet_produksi_gid'   => env('GOOGLE_SHEET_PRODUKSI_GID', '182793995'),
                'sheet_distribusi_gid' => env('GOOGLE_SHEET_DISTRIBUSI_GID', '2108809825'),
                'deskripsi'            => 'Laporan harian produksi dan distribusi PKS',
                'is_active'            => true,
            ]
        );
    }
}
