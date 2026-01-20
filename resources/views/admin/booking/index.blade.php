@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Manajemen Transaksi</h2>
        <a href="{{ route('booking.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Booking Baru
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Info Lapangan</th>
                            <th>Pelanggan</th>
                            <th>Jadwal Main</th>
                            <th>Tagihan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $b->lapangan?->nama_lapangan ?? '-' }}</strong></td>
                            <td>
                                {{ $b->pelanggan?->nama ?? '-' }}<br>
                                <small class="text-muted">{{ $b->pelanggan?->nomor_telepon }}</small>
                            </td>
                            <td>
                                <div class="badge bg-light text-dark mb-1">{{ date('d M Y', strtotime($b->waktu_mulai)) }}</div><br>
                                <small class="fw-bold text-primary">
                                    {{ date('H:i', strtotime($b->waktu_mulai)) }} - {{ date('H:i', strtotime($b->waktu_selesai)) }}
                                </small>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($b->total_biaya) }}</td>
                            <td>
                                @if($b->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($b->status == 'dikonfirmasi') <span class="badge bg-success">Lunas</span>
                                @else <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($b->status == 'pending')
                                <div class="btn-group">
                                    <a href="/admin/status/{{ $b->id }}/dikonfirmasi" class="btn btn-sm btn-success" title="Terima">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <a href="/admin/status/{{ $b->id }}/batal" class="btn btn-sm btn-outline-danger" title="Tolak" onclick="return confirm('Batalkan booking ini?')">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                                @else
                                <i class="bi bi-check-circle-fill text-secondary fs-5"></i>
                                @endif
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