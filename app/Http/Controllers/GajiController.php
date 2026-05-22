<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\User;

class GajiController extends Controller
{
    // 1. Halaman untuk melihat semua riwayat gaji
    public function index()
    {
        $semuaGaji = Gaji::with('user')->get();
        return view('gaji.index', compact('semuaGaji'));
    }

    // 2. Halaman form untuk input gaji baru
    public function create()
    {
        $karyawan = User::all(); // Mengambil semua data user/karyawan untuk dipilih di form
        return view('gaji.create', compact('karyawan'));
    }

    // 3. Proses menyimpan dan menghitung matematika gajinya
    public function store(Request $request)
    {
        // RUMUS MATEMATIKA SIMPEL
        $gaji_pokok = $request->gaji_pokok;
        $tunjangan = $request->tunjangan;
        $potongan = $request->potongan;

        // Gaji Bersih = Gaji Pokok + Tunjangan - Potongan
        $gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

        // Simpan ke Database
        Gaji::create([
            'user_id' => $request->user_id,
            'bulan' => $request->bulan,
            'gaji_pokok' => $gaji_pokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'gaji_bersih' => $gaji_bersih,
        ]);

        return redirect()->route('gaji.index')->with('sukses', 'Gaji berhasil dihitung dan disimpan!');
    }

    // 4. Halaman untuk menampilkan Form Edit
    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);
        $karyawan = User::all();
        return view('gaji.edit', compact('gaji', 'karyawan'));
    }

    // 5. Proses menyimpan perubahan data (Update)
    public function update(Request $request, $id)
    {
        $gaji = Gaji::findOrFail($id);

        // Hitung ulang matematika gajinya kalau ada angka yang diubah
        $gaji_bersih = $request->gaji_pokok + $request->tunjangan - $request->potongan;

        $gaji->update([
            'user_id' => $request->user_id,
            'bulan' => $request->bulan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
            'potongan' => $request->potongan,
            'gaji_bersih' => $gaji_bersih,
        ]);

        return redirect()->route('gaji.index')->with('sukses', 'Data gaji berhasil diperbarui!');
    }

    // 6. Proses menghapus data
    public function destroy($id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->delete();

        return redirect()->route('gaji.index')->with('sukses', 'Data gaji berhasil dihapus!');
    }
}
