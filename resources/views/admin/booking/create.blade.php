@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-link text-decoration-none text-dark p-0 me-3">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>
        <h3 class="mb-0 fw-bold">Catat Booking Baru</h3>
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

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Pelanggan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="pelanggan_id" class="form-select form-select-lg" required>
                                    <option value="">-- Cari Nama Pelanggan --</option>
                                    @foreach($pelanggans as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nomor_telepon }})</option>
                                    @endforeach
                                </select>
                                <a href="{{ route('pelanggan.create') }}" class="btn btn-outline-primary" target="_blank">
                                    <i class="bi bi-person-plus"></i> Baru
                                </a>
                            </div>
                            <small class="text-muted">Jika pelanggan belum ada, klik tombol "Baru".</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Lapangan <span class="text-danger">*</span></label>
                            <select name="id_lapangan" id="lapangan" class="form-select form-select-lg" required>
                                <option value="" data-harga="0">-- Pilih Lapangan --</option>
                                @foreach($lapangans as $l)
                                    <option value="{{ $l->id }}" data-harga="{{ $l->harga_per_jam }}">
                                        {{ $l->nama_lapangan }} — Rp {{ number_format($l->harga_per_jam) }} / jam
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Waktu Mulai</label>
                                <input type="datetime-local" name="waktu_mulai" id="mulai" class="form-control form-control-lg" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Waktu Selesai</label>
                                <input type="datetime-local" name="waktu_selesai" id="selesai" class="form-control form-control-lg" required>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg px-4">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-calendar-check me-2"></i> Simpan Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-calculator"></i> Rincian Biaya</h5>
                    
                    <div class="mb-3">
                        <small class="opacity-75">Harga Lapangan / Jam</small>
                        <h4 class="fw-bold" id="preview_harga">Rp 0</h4>
                    </div>

                    <div class="mb-3">
                        <small class="opacity-75">Durasi Sewa</small>
                        <h4 class="fw-bold" id="preview_durasi">0 Jam</h4>
                    </div>

                    <hr class="border-white opacity-50">

                    <div class="mb-0">
                        <small class="opacity-75">Total Tagihan</small>
                        <h2 class="fw-bold display-6" id="preview_total">Rp 0</h2>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-3 border-0 shadow-sm rounded-3">
                <i class="bi bi-info-circle-fill me-2"></i> Sistem akan otomatis membulatkan durasi ke atas (Contoh: 1 jam 15 menit dihitung 2 jam).
            </div>
        </div>
    </div>
</div>

<script>
    const inputMulai = document.getElementById('mulai');
    const inputSelesai = document.getElementById('selesai');
    const selectLapangan = document.getElementById('lapangan');
    
    // Element untuk menampilkan hasil
    const textHarga = document.getElementById('preview_harga');
    const textDurasi = document.getElementById('preview_durasi');
    const textTotal = document.getElementById('preview_total');

    function hitung() {
        const waktuMulai = new Date(inputMulai.value);
        const waktuSelesai = new Date(inputSelesai.value);
        
        // Ambil harga dari atribut 'data-harga' di option yang dipilih
        const hargaPerJam = selectLapangan.options[selectLapangan.selectedIndex].dataset.harga || 0;

        // Tampilkan Harga Dasar
        textHarga.innerText = "Rp " + parseInt(hargaPerJam).toLocaleString('id-ID');

        if (waktuMulai && waktuSelesai && hargaPerJam > 0 && waktuSelesai > waktuMulai) {
            
            // Hitung selisih waktu dalam milidetik
            const selisihMs = waktuSelesai - waktuMulai;
            
            // Ubah ke jam (1 jam = 3600000 ms)
            const durasiDesimal = selisihMs / 3600000;
            
            // Bulatkan ke atas (Logic bisnis sewa lapangan: lewat dikit bayar full 1 jam)
            const durasiBulat = Math.ceil(durasiDesimal);

            // Hitung Total
            const totalBayar = durasiBulat * hargaPerJam;

            // Update Tampilan
            textDurasi.innerText = durasiBulat + " Jam";
            textTotal.innerText = "Rp " + totalBayar.toLocaleString('id-ID');
        } else {
            // Reset jika data belum lengkap
            textDurasi.innerText = "0 Jam";
            textTotal.innerText = "Rp 0";
        }
    }

    // Jalankan fungsi setiap kali user mengubah input
    inputMulai.addEventListener('input', hitung);
    inputSelesai.addEventListener('input', hitung);
    selectLapangan.addEventListener('change', hitung);
</script>
@endsection