@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Laporan & Statistik</h2>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
            <select name="lapangan_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Semua Lapangan --</option>
                @foreach($lapangans as $l)
                <option value="{{ $l->id }}" {{ $filter_lapangan == $l->id ? 'selected' : '' }}>
                    {{ $l->nama_lapangan }}
                </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-success text-white border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase">Total Pendapatan</h6>
                    <h2 class="fw-bold">Rp {{ number_format($total_pendapatan) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-primary text-white border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase">Total Transaksi Berhasil</h6>
                    <h2 class="fw-bold">{{ $total_transaksi }} Booking</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Rincian Laporan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Lapangan</th>
                            <th>Pelanggan</th>
                            <th>Pendapatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ date('d M Y', strtotime($b->waktu_mulai)) }}</td>
                            <td>{{ $b->lapangan?->nama_lapangan ?? 'Terhapus' }}</td>
                            <td>{{ $b->pelanggan?->nama ?? 'Terhapus' }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($b->total_biaya) }}</td>
                            <td>
                                <span class="badge {{ $b->status == 'dikonfirmasi' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Tidak ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection