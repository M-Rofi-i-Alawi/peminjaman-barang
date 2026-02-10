@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box"></i> Daftar Barang</h5>
        <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
    </div>
    
    <div class="card-body">
        <!-- Filter & Search -->
        <form method="GET" action="{{ route('barang.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama barang..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        
        <!-- Hasil Filter -->
        @if(request('search') || request('kategori') || request('status'))
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                Menampilkan hasil filter
                @if(request('search'))
                    untuk "<strong>{{ request('search') }}</strong>"
                @endif
                @if(request('kategori'))
                    kategori: <strong>{{ $kategoris->find(request('kategori'))->nama ?? '' }}</strong>
                @endif
                @if(request('status'))
                    status: <strong>{{ ucfirst(request('status')) }}</strong>
                @endif
                - Ditemukan <strong>{{ $barangs->count() }}</strong> barang
            </div>
        @endif

        <!-- TABEL BARANG - INI YANG PENTING! -->
        @if($barangs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($barangs as $key => $b)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td><strong>{{ $b->nama }}</strong></td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $b->kategori->nama ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $b->stok }}</td>

                        {{-- STATUS STOK --}}
                        <td>
                            @if($b->stok > 5)
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($b->stok > 0)
                                <span class="badge bg-warning text-dark">Stok Menipis</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>

                        {{-- KONDISI BARANG (DITENTUKAN ADMIN) --}}
                        <td>
                            @switch($b->kondisi)
                                @case('baik')
                                    <span class="badge bg-success">Baik</span>
                                    @break
                                @case('rusak_ringan')
                                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @break
                                @case('rusak_berat')
                                    <span class="badge bg-danger">Rusak Berat</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">-</span>
                            @endswitch
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <a href="{{ route('barang.show', $b->id) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <button class="btn btn-danger btn-sm btn-delete"
                                    data-id="{{ $b->id }}"
                                    data-nama="{{ $b->nama }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>


                </table>
            </div>
        @else
            <div class="alert alert-warning text-center">
                <i class="bi bi-inbox"></i> Tidak ada barang ditemukan
            </div>
        @endif
    </div>
</div>
{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                let id = this.dataset.id;
                let nama = this.dataset.nama;

                Swal.fire({
                    title: 'Yakin?',
                    text: `Barang "${nama}" akan dihapus`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/barang/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            Swal.fire(
                                data.success ? 'Berhasil' : 'Gagal',
                                data.message,
                                data.success ? 'success' : 'error'
                            ).then(() => location.reload());
                        });
                    }
                });
            });
        });
    });
</script>

@endsection