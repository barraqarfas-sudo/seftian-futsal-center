@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('lapangan.index') }}" class="btn btn-link text-decoration-none text-dark p-0 me-3">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>
        <h3 class="mb-0 fw-bold">Edit Lapangan</h3>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-4">
                            <label class="form-label fw-bold">Nama Lapangan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lapangan" class="form-control form-control-lg" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Harga Sewa Per Jam</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">Rp</span>
                                    <input type="number" name="harga_per_jam" class="form-control form-control-lg" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Status Lapangan</label>
                                <select name="status" class="form-select form-select-lg">
                                    <option value="tersedia" {{ $lapangan->status == 'tersedia' ? 'selected' : '' }}>Tersedia (Bisa Booking)</option>
                                    <option value="maintenance" {{ $lapangan->status == 'maintenance' ? 'selected' : '' }}>Maintenance (Perbaikan)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Lapangan</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                @if($lapangan->foto)
                                <div class="position-relative">
                                    <img src="{{ asset('storage/' . $lapangan->foto) }}" class="rounded shadow-sm border" width="100" height="100" style="object-fit: cover;">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">Lama</span>
                                </div>
                                @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 100px; height: 100px;">
                                    No IMG
                                </div>
                                @endif

                                <div class="flex-grow-1">
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah foto.</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Terakhir diupdate: {{ $lapangan->updated_at->diffForHumans() }}</small>
                            <div class="d-flex gap-2">
                                <a href="{{ route('lapangan.index') }}" class="btn btn-light btn-lg px-4">Batal</a>
                                <button type="submit" class="btn btn-success btn-lg px-4">
                                    <i class="bi bi-check-lg me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection