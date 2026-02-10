@extends('layouts.app')

@section('title', 'Pinjam Koleksi')

@section('content')
<h2 class="text-white mb-3"><i class="bi bi-bookmark-plus"></i> Pinjam Koleksi</h2>

<div class="card">
    <div class="card-header">Form Peminjaman Koleksi</div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_peminjam" class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_peminjam') is-invalid @enderror" 
                           id="nama_peminjam" name="nama_peminjam" value="{{ old('nama_peminjam') }}" 
                           placeholder="Contoh: Budi Santoso" required>
                    @error('nama_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="jenis_peminjam" class="form-label">Jenis Peminjam <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_peminjam') is-invalid @enderror" 
                            id="jenis_peminjam" name="jenis_peminjam" required onchange="toggleKelas()">
                        <option value="">Pilih Jenis</option>
                        <option value="Siswa" {{ old('jenis_peminjam') == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="Guru" {{ old('jenis_peminjam') == 'Guru' ? 'selected' : '' }}>Guru</option>
                        <option value="Karyawan" {{ old('jenis_peminjam') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                    @error('jenis_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3" id="kelasField" style="display: none;">
                <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                       id="kelas" name="kelas" value="{{ old('kelas') }}" 
                       placeholder="Contoh: X RPL 1, XI TKJ 2, XII OTKP 1">
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Hanya diisi jika peminjam adalah Siswa</small>
            </div>

            <div class="mb-3">
                <label for="id_barang" class="form-label">Koleksi <span class="text-danger">*</span></label>
                <select class="form-select @error('id_barang') is-invalid @enderror" 
                        id="id_barang" name="id_barang" required onchange="updateStok()">
                    <option value="">Pilih Koleksi</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}" 
                                data-stok="{{ $barang->stok }}" 
                                {{ old('id_barang') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama }} ({{ $barang->kategori->nama }}) - Stok: {{ $barang->stok }}
                        </option>
                    @endforeach
                </select>
                @error('id_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jumlah_item" class="form-label">Jumlah Item <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('jumlah_item') is-invalid @enderror" 
                           id="jumlah_item" name="jumlah_item" value="{{ old('jumlah_item', 1) }}" min="1" required>
                    @error('jumlah_item')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" id="stok-info">Pilih koleksi terlebih dahulu</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="tgl_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror" 
                           id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                    @error('tgl_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Catatan:</strong> Koleksi yang dipinjam akan mengurangi stok otomatis. 
                Pastikan untuk mengembalikan setelah selesai digunakan.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Peminjaman
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleKelas() {
    const jenisPeminjam = document.getElementById('jenis_peminjam').value;
    const kelasField = document.getElementById('kelasField');
    const kelasInput = document.getElementById('kelas');
    
    if (jenisPeminjam === 'Siswa') {
        kelasField.style.display = 'block';
        kelasInput.required = true;
    } else {
        kelasField.style.display = 'none';
        kelasInput.required = false;
        kelasInput.value = '';
    }
}

function updateStok() {
    const select = document.getElementById('id_barang');
    const selectedOption = select.options[select.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    const stokInfo = document.getElementById('stok-info');
    const jumlahInput = document.getElementById('jumlah_item');
    
    if (stok) {
        stokInfo.textContent = `Stok tersedia: ${stok}`;
        stokInfo.className = 'text-success';
        jumlahInput.setAttribute('max', stok);
    } else {
        stokInfo.textContent = 'Pilih koleksi terlebih dahulu';
        stokInfo.className = 'text-muted';
        jumlahInput.removeAttribute('max');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleKelas();
    updateStok();
});
</script>
@endpush
@endsection