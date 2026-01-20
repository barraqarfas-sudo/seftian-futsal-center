@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('pelanggan.index') }}" class="btn btn-link text-decoration-none text-dark p-0 me-3">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>
        <h3 class="mb-0 fw-bold">Tambah Pelanggan Baru</h3>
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

                    <form action="{{ route('pelanggan.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan nama pelanggan" value="{{ old('nama') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Nomor Telepon / WA <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                    <input type="number" name="nomor_telepon" class="form-control form-control-lg" placeholder="08xxxxxxxx" value="{{ old('nomor_telepon') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Email (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="contoh@email.com" value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Alamat (Opsional)</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap...">{{ old('alamat') }}</textarea>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-light btn-lg px-4">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-save me-2"></i> Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold"><i class="bi bi-info-circle me-2"></i> Informasi</h5>
                    <p class="small opacity-75 mb-0">
                        Pastikan Nomor Telepon aktif agar mudah dihubungi saat konfirmasi booking lapangan. Email bersifat opsional.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection