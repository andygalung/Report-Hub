<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SheetCache extends Model
{
    protected $table = 'sheet_cache';

    protected $fillable = [
        'sheet_id',
        'gid',
        'sheet_name',
        'data_json',
        'synced_at',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    public function getDataAttribute(): array
    {
        return json_decode($this->data_json, true) ?? [];
    }
}
