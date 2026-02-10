<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_kategori' => Kategori::count(),
            'total_barang' => Barang::count(),
            'total_peminjaman' => Peminjaman::where('status', 'dipinjam')->count(),
            'barang_tersedia' => Barang::where('stok', '>', 0)->count(),
            'barang_habis' => Barang::where('stok', '=', 0)->count(),
        ];

        $recent_peminjaman = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        $low_stock = Barang::with('kategori')
            ->where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->get();

        return view('dashboard', compact('stats', 'recent_peminjaman', 'low_stock'));
    }
}