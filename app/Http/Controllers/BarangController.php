<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');
        
        // Search
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        
        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }
        
        // Filter Status
        if ($request->filled('status')) {
            if ($request->status == 'tersedia') {
                $query->where('stok', '>', 5);
            } elseif ($request->status == 'menipis') {
                $query->where('stok', '>', 0)->where('stok', '<=', 5);
            } elseif ($request->status == 'habis') {
                $query->where('stok', 0);
            }
        }
        
        $barangs = $query->orderBy('nama')->get();
        $kategoris = Kategori::all();
        
        return view('barang.index', compact('barangs', 'kategoris'));
    }

    

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'stok' => 'required|integer|min:0',
            'id_kategori' => 'required|exists:kategori,id',
            'kondisi' => 'nullable|in:baik,rusak_ringan,rusak_berat',
        ]);

        Barang::create([
            'nama' => $request->nama,
            'stok' => $request->stok,
            'id_kategori' => $request->id_kategori,
            'kondisi' => $request->kondisi ?? 'baik', // DEFAULT ADMIN
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }


    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'stok' => 'required|integer|min:0',
            'id_kategori' => 'required|exists:kategori,id',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->peminjaman()->where('status', 'dipinjam')->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak bisa dihapus karena sedang dipinjam!'
            ], 400);
        }

        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus!'
        ]);
    }



    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'peminjaman.user']);
        return view('barang.show', compact('barang'));
    }
}