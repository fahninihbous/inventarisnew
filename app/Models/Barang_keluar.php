<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use  Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang_keluar extends Model
{
    protected $table = 'barang_keluars';

    protected $fillable = [
        'id_barang',
        'merk',
        'jumlah',
        'keterangan',
        'tanggal_keluar_barang',
    ];
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }
}
