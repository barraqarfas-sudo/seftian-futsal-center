<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    // 1. TAMPILKAN SEMUA LAPANGAN
    public function index()
    {
        $lapangans = Lapangan::all();
        return view('admin.lapangan.index', compact('lapangans'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('admin.lapangan.create');
    }

    // 3. PROSES SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_lapangan' => 'required',
            'harga_per_jam' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validasi foto
        ]);

        // Upload Foto
        $path = $request->file('foto')->store('lapangan-img', 'public');

        Lapangan::create([
            'nama_lapangan' => $request->nama_lapangan,
            'deskripsi' => $request->deskripsi,
            'harga_per_jam' => $request->harga_per_jam,
            'foto' => $path,
            'status' => 'tersedia'
        ]);

        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    // 5. PROSES UPDATE
    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $request->validate([
            'nama_lapangan' => 'required',
            'harga_per_jam' => 'required|numeric',
        ]);

        $data = $request->all();

        // Cek jika ada upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($lapangan->foto) {
                Storage::disk('public')->delete($lapangan->foto);
            }
            // Simpan foto baru
            $data['foto'] = $request->file('foto')->store('lapangan-img', 'public');
        }

        $lapangan->update($data);

        return redirect()->route('lapangan.index')->with('success', 'Data lapangan diperbarui!');
    }

    // 6. HAPUS LAPANGAN
    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        
        // Hapus file foto dari penyimpanan
        if ($lapangan->foto) {
            Storage::disk('public')->delete($lapangan->foto);
        }
        
        $lapangan->delete();

        return back()->with('success', 'Lapangan dihapus!');
    }
}