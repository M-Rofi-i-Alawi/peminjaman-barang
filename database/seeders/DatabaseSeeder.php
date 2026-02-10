<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'username' => 'user',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Create Kategori
        $kategoriElektronik = Kategori::create([
            'nama' => 'Elektronik',
            'deskripsi' => 'Barang-barang elektronik untuk pembelajaran',
        ]);

        $kategoriOlahraga = Kategori::create([
            'nama' => 'Olahraga',
            'deskripsi' => 'Peralatan olahraga untuk kegiatan siswa',
        ]);

        $kategoriAlat = Kategori::create([
            'nama' => 'Alat Tulis',
            'deskripsi' => 'Alat tulis dan perlengkapan kantor',
        ]);

        $kategoriBuku = Kategori::create([
            'nama' => 'Buku',
            'deskripsi' => 'Buku pelajaran dan referensi',
        ]);

        // Create Barang Elektronik
        Barang::create([
            'nama' => 'Laptop Acer Aspire',
            'stok' => 10,
            'id_kategori' => $kategoriElektronik->id,
        ]);

        Barang::create([
            'nama' => 'Proyektor Epson',
            'stok' => 5,
            'id_kategori' => $kategoriElektronik->id,
        ]);

        Barang::create([
            'nama' => 'Kamera Canon EOS',
            'stok' => 3,
            'id_kategori' => $kategoriElektronik->id,
        ]);

        // Create Barang Olahraga
        Barang::create([
            'nama' => 'Bola Sepak',
            'stok' => 20,
            'id_kategori' => $kategoriOlahraga->id,
        ]);

        Barang::create([
            'nama' => 'Bola Basket',
            'stok' => 15,
            'id_kategori' => $kategoriOlahraga->id,
        ]);

        Barang::create([
            'nama' => 'Raket Badminton',
            'stok' => 25,
            'id_kategori' => $kategoriOlahraga->id,
        ]);

        // Create Alat Tulis
        Barang::create([
            'nama' => 'Spidol Whiteboard',
            'stok' => 50,
            'id_kategori' => $kategoriAlat->id,
        ]);

        Barang::create([
            'nama' => 'Penghapus Papan Tulis',
            'stok' => 30,
            'id_kategori' => $kategoriAlat->id,
        ]);

        // Create Buku
        Barang::create([
            'nama' => 'Buku Matematika Kelas 10',
            'stok' => 40,
            'id_kategori' => $kategoriBuku->id,
        ]);

        Barang::create([
            'nama' => 'Buku Fisika Kelas 11',
            'stok' => 35,
            'id_kategori' => $kategoriBuku->id,
        ]);
    }
}