@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-4">
        <h3>Manajemen Lapangan</h3>
        <a href="{{ route('lapangan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Lapangan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Lapangan</th>
                        <th>Harga / Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lapangans as $l)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td width="100">
                            @if($l->foto)
                            <img src="{{ asset('storage/' . $l->foto) }}" width="80" class="rounded">
                            @else
                            <span class="text-muted">No IMG</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $l->nama_lapangan }}</strong><br>
                            <small class="text-muted">{{ $l->deskripsi }}</small>
                        </td>
                        <td>Rp {{ number_format($l->harga_per_jam) }}</td>
                        <td>
                            <span class="badge {{ $l->status == 'tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($l->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('lapangan.edit', $l->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('lapangan.destroy', $l->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection