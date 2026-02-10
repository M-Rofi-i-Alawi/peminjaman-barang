@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Daftar Peminjaman</h5>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Pinjam Barang
        </a>
    </div>
    
    <div class="card-body">
        <!-- Filter & Search -->
        <form method="GET" action="{{ route('peminjaman.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama peminjam..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Siswa" {{ request('jenis') == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="Guru" {{ request('jenis') == 'Guru' ? 'selected' : '' }}>Guru</option>
                        <option value="Karyawan" {{ request('jenis') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        
        @if(request()->hasAny(['search', 'jenis', 'status']))
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                Menampilkan hasil filter - Ditemukan <strong>{{ $peminjamans->count() }}</strong> data
            </div>
        @endif

        <!-- Tabel Peminjaman -->
        @if($peminjamans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Peminjam</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamans as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <strong>{{ $p->nama_peminjam }}</strong><br>
                                @if($p->jenis_peminjam === 'Siswa')
                                    <span class="badge bg-primary">Siswa - {{ $p->kelas }}</span>
                                @elseif($p->jenis_peminjam === 'Guru')
                                    <span class="badge bg-success">Guru</span>
                                @else
                                    <span class="badge bg-info">Karyawan</span>
                                @endif
                                <br>
                                <small class="text-muted">by {{ $p->user->username }}</small>
                            </td>
                            <td>{{ $p->barang->nama }}</td>
                            <td><span class="badge bg-secondary">{{ $p->barang->kategori->nama }}</span></td>
                            <td>{{ $p->jumlah_item }}</td>
                            <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
                            <td>{{ $p->tgl_kembali ? $p->tgl_kembali->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($p->status == 'dipinjam')
                                    <span class="badge bg-warning">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($p->status == 'dipinjam')
                                    <form action="{{ route('peminjaman.return', $p->id) }}" method="POST" class="d-inline return-form">
                                        @csrf
                                        <button type="button" class="btn btn-success btn-sm return-btn">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-warning text-center">
                <i class="bi bi-inbox"></i> Tidak ada data peminjaman
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Konfirmasi Kembalikan dengan SweetAlert
    document.querySelectorAll('.return-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.return-form');
            
            Swal.fire({
                title: 'Kembalikan Barang?',
                text: "Pastikan barang sudah dikembalikan dalam kondisi baik!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kembalikan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
@endsection