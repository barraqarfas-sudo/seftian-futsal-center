@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('lapangan.index') }}" class="btn btn-link text-decoration-none text-dark p-0 me-3">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>
        <h3 class="mb-0 fw-bold">Tambah Lapangan Baru</h3>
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

                    <form action="{{ route('lapangan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Lapangan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lapangan" class="form-control form-control-lg" placeholder="Contoh: Lapangan A (Vinyl)" value="{{ old('nama_lapangan') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Harga Sewa Per Jam <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" name="harga_per_jam" class="form-control form-control-lg" placeholder="120000" value="{{ old('harga_per_jam') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi / Fasilitas</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Contoh: Rumput sintetis impor, jaring baru...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Lapangan <span class="text-danger">*</span></label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB.</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('lapangan.index') }}" class="btn btn-light btn-lg px-4">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-save me-2"></i> Simpan Lapangan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info bg-opacity-10 border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-lightbulb me-2"></i> Tips</h5>
                    <p class="small text-muted mb-0">
                        Upload foto yang jelas dan terang agar pelanggan lebih tertarik menyewa. Harga per jam akan menjadi dasar perhitungan otomatis di menu Booking.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection