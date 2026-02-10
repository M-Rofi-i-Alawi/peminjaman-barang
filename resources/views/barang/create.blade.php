@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<h2 class="text-white mb-3"><i class="bi bi-box"></i> Tambah Barang</h2>

<div class="card">
    <div class="card-header">Form Tambah Barang</div>
    <div class="card-body">
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                       id="nama" name="nama" value="{{ old('nama') }}" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select class="form-select @error('id_kategori') is-invalid @enderror" 
                        id="id_kategori" name="id_kategori" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('id_kategori') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                       id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
           <div class="mb-3">
                <label class="form-label">Kondisi Barang</label>
                <select name="kondisi" class="form-select" required>
                    <option value="baik" {{ old('kondisi', $barang->kondisi ?? '') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ old('kondisi', $barang->kondisi ?? '') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ old('kondisi', $barang->kondisi ?? '') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>


            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection