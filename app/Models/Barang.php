<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    protected $fillable = [
        'nama_barang',
        'stok',
    ];
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id');
    }
    public function barang_masuks(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id');
    }
    public function barang_keluars(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id');
    }
    public function pengembalians(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id');
    }
}