<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSheet extends Model
{
    protected $table = 'laporan_sheets';

    protected $fillable = [
        'nama',
        'kode',
        'sheet_id',
        'sheet_produksi_gid',
        'sheet_distribusi_gid',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
