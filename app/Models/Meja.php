<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meja extends Model
{
    protected $table = 'meja';

    protected $fillable = [
        'cabang_id',
        'nomor_meja',
        'area',
        'kode_qr',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }
}