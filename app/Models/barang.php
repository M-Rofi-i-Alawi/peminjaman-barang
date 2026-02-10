<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'nama',
        'stok',
        'id_kategori',
        'kondisi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_barang');
    }

    public function isAvailable(): bool
    {
        return $this->stok > 0;
    }

    public function getStatusAttribute(): string
    {
        return $this->stok > 0 ? 'Tersedia' : 'Habis';
    }
}