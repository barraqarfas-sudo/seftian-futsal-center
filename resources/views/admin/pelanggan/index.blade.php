@extends('layouts.admin') @section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Manajemen Pelanggan</h3>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Tambah Pelanggan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelanggans as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $p->nama }}</strong><br>
                                <small class="text-muted">Member sejak: {{ $p->created_at->format('d M Y') }}</small>
                            </td>
                            <td>
                                <i class="bi bi-telephone text-primary"></i> {{ $p->nomor_telepon }}
                                @if($p->email)
                                    <br><i class="bi bi-envelope text-muted"></i> <small>{{ $p->email }}</small>
                                @endif
                            </td>
                            <td>{{ $p->alamat ?? '-' }}</td>
                            <td>
                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini? Semua history booking dia akan ikut terhapus!')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection