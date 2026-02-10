<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'id_user',
        'id_barang',
        'nama_peminjam',
        'jenis_peminjam',  // BARU
        'kelas',            // BARU
        'jumlah_item',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function isActive(): bool
    {
        return $this->status === 'dipinjam';
    }

    public function markAsReturned()
    {
        $this->status = 'dikembalikan';
        $this->tgl_kembali = now();
        $this->save();

        $this->barang->increment('stok', $this->jumlah_item);
    }
    
    // BARU - Helper untuk display
    public function getIdentitasLengkapAttribute(): string
    {
        $identitas = $this->nama_peminjam . ' (' . $this->jenis_peminjam;
        if ($this->jenis_peminjam === 'Siswa' && $this->kelas) {
            $identitas .= ' - ' . $this->kelas;
        }
        $identitas .= ')';
        return $identitas;
    }
}