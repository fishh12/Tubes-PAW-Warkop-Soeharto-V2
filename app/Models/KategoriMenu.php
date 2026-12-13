<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMenu extends Model
{
    protected $table = 'kategori_menu';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class, 'kategori_id');
    }
}