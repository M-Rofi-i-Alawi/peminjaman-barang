<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['barang', 'user']);
        
        // Search
        if ($request->filled('search')) {
            $query->where('nama_peminjam', 'like', '%' . $request->search . '%');
        }
        
        // Filter Jenis
        if ($request->filled('jenis')) {
            $query->where('jenis_peminjam', $request->jenis);
        }
        
        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $peminjamans = $query->orderBy('created_at', 'desc')->get();
        
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $rules = [
            'id_barang' => 'required|exists:barang,id',
            'nama_peminjam' => 'required|max:255',
            'jenis_peminjam' => 'required|in:Siswa,Guru,Karyawan',
            'jumlah_item' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date',
        ];
        
        // Kelas wajib jika jenis peminjam adalah Siswa
        if ($request->jenis_peminjam === 'Siswa') {
            $rules['kelas'] = 'required|max:50';
        }
        
        $request->validate($rules);

        $barang = Barang::findOrFail($request->id_barang);

        if ($barang->stok < $request->jumlah_item) {
            return back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok);
        }

        DB::transaction(function () use ($request, $barang) {
            Peminjaman::create([
                'id_user' => Auth::id(),
                'id_barang' => $request->id_barang,
                'nama_peminjam' => $request->nama_peminjam,
                'jenis_peminjam' => $request->jenis_peminjam,
                'kelas' => $request->jenis_peminjam === 'Siswa' ? $request->kelas : null,
                'jumlah_item' => $request->jumlah_item,
                'tgl_pinjam' => $request->tgl_pinjam,
                'status' => 'dipinjam',
            ]);

            $barang->decrement('stok', $request->jumlah_item);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dibuat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['barang', 'user']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function return(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan!');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->markAsReturned();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Barang berhasil dikembalikan!');
    }
}