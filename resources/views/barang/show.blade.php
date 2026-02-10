@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<h2 class="text-white mb-3"><i class="bi bi-box-seam"></i> Detail Barang</h2>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Informasi Barang</div>
            <div class="card-body">
                <h4 class="mb-3">{{ $barang->nama }}</h4>
                
                <div class="mb-3">
                    <label class="text-muted small">Kategori</label>
                    <p class="mb-0">
                        <span class="badge bg-secondary">{{ $barang->kategori->nama }}</span>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Stok</label>
                    <h3 class="mb-0">{{ $barang->stok }}</h3>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Status</label>
                    <p class="mb-0">
                        @if($barang->stok > 10)
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($barang->stok > 0)
                            <span class="badge bg-warning">Stok Menipis</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </p>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Peminjaman</div>
            <div class="card-body">
                @if($barang->peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>User</th>
                                    <th>Jumlah</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barang->peminjaman as $p)
                                <tr>
                                    <td>{{ $p->nama_peminjam }}</td>
                                    <td>{{ $p->user->username }}</td>
                                    <td>{{ $p->jumlah_item }}</td>
                                    <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $p->tgl_kembali ? $p->tgl_kembali->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        @if($p->status == 'dipinjam')
                                            <span class="badge bg-warning">Dipinjam</span>
                                        @else
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted py-5">Belum ada riwayat peminjaman</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection