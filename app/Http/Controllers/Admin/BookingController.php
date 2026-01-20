<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * 1. DASHBOARD UTAMA (LAPORAN & STATISTIK)
     * Menampilkan total pendapatan dan data booking dengan Filter Lapangan.
     */
    public function index(Request $request)
    {
        // Ambil ID lapangan dari filter (jika ada)
        $filter_lapangan = $request->query('lapangan_id');

        // Query Dasar: Ambil data relasi
        $query = Pemesanan::with(['pelanggan', 'lapangan'])
            ->where('status', '!=', 'batal'); // Data batal tidak masuk laporan keuangan

        // Jika ada filter lapangan, tambahkan kondisi where
        if ($filter_lapangan) {
            $query->where('id_lapangan', $filter_lapangan);
        }

        $bookings = $query->latest()->get();

        // Hitung Statistik
        $total_pendapatan = $bookings->sum('total_biaya');
        $total_transaksi = $bookings->count();

        // Data untuk dropdown filter
        $lapangans = Lapangan::all();

        return view('admin.index', compact('bookings', 'lapangans', 'total_pendapatan', 'total_transaksi', 'filter_lapangan'));
    }

    /**
     * 2. HALAMAN TRANSAKSI (KONFIRMASI)
     * Tempat admin mengelola status booking (Terima/Tolak/Lunas).
     */
    public function transaksi()
    {
        // Ambil SEMUA data (termasuk yang batal/pending) untuk dikelola
        $bookings = Pemesanan::with(['pelanggan', 'lapangan'])
            ->latest()
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * 3. FORM CREATE (BOOKING BARU)
     */
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama', 'asc')->get();
        $lapangans = Lapangan::where('status', 'tersedia')->get();

        return view('admin.booking.create', compact('pelanggans', 'lapangans'));
    }

    /**
     * 4. PROSES SIMPAN (STORE) DENGAN CEK BENTROK
     */
    public function store(Request $request)
    {
        // A. Validasi
        $request->validate([
            'pelanggan_id'  => 'required|exists:pelanggans,id',
            'id_lapangan'   => 'required|exists:lapangans,id',
            'waktu_mulai'   => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ]);

        $start = Carbon::parse($request->waktu_mulai);
        $end   = Carbon::parse($request->waktu_selesai);

        // B. Cek Jadwal Bentrok
        $bentrok = Pemesanan::where('id_lapangan', $request->id_lapangan)
            ->where('status', '!=', 'batal') // Abaikan yang sudah batal
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($q) use ($start, $end) {
                    $q->where('waktu_mulai', '<', $end)
                        ->where('waktu_selesai', '>', $start);
                });
            })
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors(['waktu_mulai' => 'Gagal! Lapangan sudah dibooking pada jam tersebut.']);
        }

        // C. Hitung Biaya
        $lapangan = Lapangan::findOrFail($request->id_lapangan);
        $durasi_jam = ceil($start->floatDiffInHours($end)); // Pembulatan ke atas
        if ($durasi_jam < 1) $durasi_jam = 1;

        $total_biaya = $durasi_jam * $lapangan->harga_per_jam;

        // D. Simpan
        Pemesanan::create([
            'pelanggan_id'  => $request->pelanggan_id,
            'id_lapangan'   => $request->id_lapangan,
            'waktu_mulai'   => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'total_biaya'   => $total_biaya,
            'status'        => 'pending',
        ]);

        // Redirect ke halaman Transaksi
        return redirect()->route('admin.transaksi')
            ->with('success', 'Booking berhasil! Total Tagihan: Rp ' . number_format($total_biaya));
    }

    /**
     * 5. UPDATE STATUS
     */
    public function updateStatus($id, $status)
    {
        $booking = Pemesanan::findOrFail($id);
        $booking->update(['status' => $status]);

        // Redirect kembali ke halaman Transaksi
        return redirect()->route('admin.transaksi')->with('success', 'Status berhasil diperbarui!');
    }
}
