@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<h2 class="text-white mb-3"><i class="bi bi-clipboard"></i> Detail Peminjaman</h2>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Informasi Peminjaman
        @if($peminjaman->status == 'dipinjam')
            <span class="badge bg-warning">Masih Dipinjam</span>
        @else
            <span class="badge bg-success">Sudah Dikembalikan</span>
        @endif
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <h5 class="text-muted mb-3">Data Peminjam</h5>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Nama Peminjam</label>
                        <p class="mb-0"><strong>{{ $peminjaman->nama_peminjam }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Diinput oleh User</label>
                        <p class="mb-0">{{ $peminjaman->user->username }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Status</label>
                        <p class="mb-0">
                            @if($peminjaman->status == 'dipinjam')
                                <span class="badge bg-warning">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-4">
                    <h5 class="text-muted mb-3">Data Barang</h5>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Nama Barang</label>
                        <p class="mb-0"><strong>{{ $peminjaman->barang->nama }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Kategori</label>
                        <p class="mb-0">
                            <span class="badge bg-secondary">{{ $peminjaman->barang->kategori->nama }}</span>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Jumlah Item Dipinjam</label>
                        <h4 class="mb-0 text-primary">{{ $peminjaman->jumlah_item }}</h4>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Stok Barang Saat Ini</label>
                        <p class="mb-0">{{ $peminjaman->barang->stok }} item</p>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="text-muted small">Tanggal Pinjam</label>
                    <p class="mb-0">
                        <i class="bi bi-calendar"></i> {{ $peminjaman->tgl_pinjam->format('d F Y') }}
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="text-muted small">Tanggal Kembali</label>
                    <p class="mb-0">
                        @if($peminjaman->tgl_kembali)
                            <i class="bi bi-calendar-check"></i> {{ $peminjaman->tgl_kembali->format('d F Y') }}
                        @else
                            <span class="text-muted">Belum dikembalikan</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if($peminjaman->status == 'dikembalikan' && $peminjaman->tgl_kembali)
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                Barang telah dikembalikan pada tanggal {{ $peminjaman->tgl_kembali->format('d F Y') }}
            </div>
        @endif

        <div class="d-flex gap-2 mt-4">
            @if($peminjaman->status == 'dipinjam')
                <form action="{{ route('peminjaman.return', $peminjaman) }}" method="POST" 
                      onsubmit="return confirm('Konfirmasi pengembalian barang?')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Kembalikan Barang
                    </button>
                </form>
            @endif
            
            <a href="{{ route('barang.show', $peminjaman->barang) }}" class="btn btn-info">
                <i class="bi bi-box-seam"></i> Lihat Barang
            </a>

            @if(Auth::user()->isAdmin())
                <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            @endif
            
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection