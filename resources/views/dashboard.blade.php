@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="dashboard-hero p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-box">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <div>
                    <h2 class="mb-1 fw-bold text-white">
                        Dashboard Perpustakaan
                    </h2>
                    <p class="mb-0 text-white-50">
                        Sistem Informasi Inventaris SMKN 1 Cianjur. Tempatnya peminjaman barang-barang yang dibutuhkan selama pembelajaran di Lokasi Atas (LA).
                    </p>
                </div>
            </div>

            <div class="welcome-box mt-4">
                <i class="bi bi-person-circle me-2"></i>
                Selamat datang,
                <strong>{{ Auth::user()->username }}</strong> 👋
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Barang</p>
                    <h3 class="text-primary">{{ $stats['total_barang'] }}</h3>
                </div>
                <i class="bi bi-box icon text-primary" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Barang Tersedia</p>
                    <h3 class="text-success">{{ $stats['barang_tersedia'] }}</h3>
                </div>
                <i class="bi bi-check-circle icon text-success" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                    <h3 class="text-warning">{{ $stats['total_peminjaman'] }}</h3>
                </div>
                <i class="bi bi-clipboard-check icon text-warning" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Kategori</p>
                    <h3 class="text-info">{{ $stats['total_kategori'] }}</h3>
                </div>
                <i class="bi bi-tags icon text-info" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <i class="bi bi-clock-history"></i> Peminjaman Terbaru
    </div>
    <div class="card-body">
    @if($recent_peminjaman->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recent_peminjaman as $p)
            <tr>
                <td>{{ $p->identitas_lengkap }}</td>
                <td>{{ $p->barang->nama }}</td>
                <td>{{ $p->jumlah_item }}</td>
                <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
                <td>
                    @if($p->status === 'dipinjam')
                        <span class="badge bg-warning">Dipinjam</span>
                    @else
                        <span class="badge bg-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center text-muted">Belum ada peminjaman</p>
    @endif

    </div>
</div>
@endsection