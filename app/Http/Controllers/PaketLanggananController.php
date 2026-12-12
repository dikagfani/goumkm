<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketLangganan;

class PaketLanggananController extends Controller
{
  // daftar semua paket
  public function index()
  {
    $pakets = PaketLangganan::latest()->get();

    return view('admin.paket-langganan', compact('pakets'));
  }

  // tambah paket baru
  public function store(Request $request)
  {
    $request->validate([
      'nama_paket'   => 'required|string|max:100|unique:paket_langganans,nama_paket',
      'harga'        => 'required|numeric|min:0',
      'durasi'       => 'required|integer|min:1',
      'status_paket' => 'required|in:aktif,nonaktif',
    ]);

    PaketLangganan::create([
      'nama_paket'   => $request->nama_paket,
      'harga'        => $request->harga,
      'durasi'       => $request->durasi,
      'status_paket' => $request->status_paket,
    ]);

    return redirect()->route('admin.paket')
      ->with('success', "Paket '{$request->nama_paket}' berhasil ditambahkan.");
  }

  // edit paket
  public function update(Request $request, $id)
  {
    $paket = PaketLangganan::findOrFail($id);

    $request->validate([
      'nama_paket'   => 'required|string|max:100|unique:paket_langganans,nama_paket,' . $paket->id_paket . ',id_paket',
      'harga'        => 'required|numeric|min:0',
      'durasi'       => 'required|integer|min:1',
      'status_paket' => 'required|in:aktif,nonaktif',
    ]);

    $paket->update([
      'nama_paket'   => $request->nama_paket,
      'harga'        => $request->harga,
      'durasi'       => $request->durasi,
      'status_paket' => $request->status_paket,
    ]);

    return redirect()->route('admin.paket')
      ->with('success', "Paket '{$paket->nama_paket}' berhasil diperbarui.");
  }

  // hapus paket
  public function destroy($id)
  {
    $paket = PaketLangganan::findOrFail($id);

    // ⚠️ Cek apakah ada langganan aktif yang pakai paket ini
    $pakai = $paket->langganans()->where('status_langganan', 'aktif')->count();
    if ($pakai > 0) {
      return redirect()->route('admin.paket')
        ->with('error', "Paket '{$paket->nama_paket}' tidak dapat dihapus karena masih digunakan oleh {$pakai} langganan aktif.");
    }

    $paket->delete();

    return redirect()->route('admin.paket')
      ->with('success', "Paket '{$paket->nama_paket}' berhasil dihapus.");
  }
}
