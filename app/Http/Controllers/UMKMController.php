<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\UMKM;
use App\Models\Kategori;
use App\Models\Langganan;
use App\Models\PaketLangganan;

class UMKMController extends Controller
{
    /**
     * Dashboard UMKM: tampilkan profil + status langganan
     */
    public function dashboard()
    {
        $idUser = Session::get('user_id');

        // Ambil UMKM milik user yang login (1:N tapi untuk demo kita ambil yang pertama)
        $umkm = UMKM::where('id_user', $idUser)
            ->with(['kategori', 'fotoUmkms', 'langganans.paketLangganan'])
            ->first();

        // Jika belum daftar UMKM, arahkan ke form pendaftaran
        if (!$umkm) {
            return redirect()->route('umkm.create');
        }

        // Ambil langganan aktif (untuk premium listing)
        $langgananAktif = $umkm->langganans
            ->where('status_langganan', 'aktif')
            ->first();

        // Daftar paket premium yang tersedia
        $paketPremium = PaketLangganan::where('status_paket', 'aktif')->get();

        return view('umkm.dashboard', compact('umkm', 'langgananAktif', 'paketPremium'));
    }

    /**
     * Tampilkan form pendaftaran UMKM
     */
    public function create()
    {
        $idUser = Session::get('user_id');

        // Cek apakah user sudah punya UMKM
        $sudahPunya = UMKM::where('id_user', $idUser)->exists();
        if ($sudahPunya) {
            return redirect()->route('umkm.dashboard')
                ->with('info', 'Anda sudah memiliki UMKM terdaftar.');
        }

        $kategoris = Kategori::all();
        return view('umkm.create', compact('kategoris'));
    }

    /**
     * Simpan data UMKM baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_umkm'    => 'required|string|max:150',
            'id_kategori'  => 'required|exists:kategoris,id_kategori',
            'deskripsi'    => 'nullable|string',
            'alamat'       => 'nullable|string',
            'no_whatsapp'  => 'nullable|string|max:20',
            'instagram'    => 'nullable|string|max:100',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $idUser = Session::get('user_id');

        $umkm = UMKM::create([
            'id_user'          => $idUser,
            'id_kategori'      => $request->id_kategori,
            'nama_umkm'        => $request->nama_umkm,
            'deskripsi'        => $request->deskripsi,
            'alamat'           => $request->alamat,
            'no_whatsapp'      => $request->no_whatsapp,
            'instagram'        => $request->instagram,
            'status_verifikasi'=> 'menunggu', // Wajib di-approve admin
        ]);

        // Upload foto (opsional)
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = 'umkm_' . $umkm->id_umkm . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $namaFile);

            $umkm->fotoUmkms()->create([
                'nama_file'  => $namaFile,
                'keterangan' => 'Foto utama usaha',
            ]);
        }

        return redirect()->route('umkm.dashboard')
            ->with('success', 'UMKM berhasil didaftarkan! Menunggu verifikasi admin.');
    }

    /**
     * Tampilkan form edit profil UMKM
     */
    public function edit()
    {
        $idUser = Session::get('user_id');
        $umkm = UMKM::where('id_user', $idUser)->firstOrFail();
        $kategoris = Kategori::all();

        return view('umkm.edit', compact('umkm', 'kategoris'));
    }

    /**
     * Update data UMKM
     */
    public function update(Request $request)
    {
        $idUser = Session::get('user_id');
        $umkm = UMKM::where('id_user', $idUser)->firstOrFail();

        $request->validate([
            'nama_umkm'    => 'required|string|max:150',
            'id_kategori'  => 'required|exists:kategoris,id_kategori',
            'deskripsi'    => 'nullable|string',
            'alamat'       => 'nullable|string',
            'no_whatsapp'  => 'nullable|string|max:20',
            'instagram'    => 'nullable|string|max:100',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $umkm->update([
            'id_kategori'      => $request->id_kategori,
            'nama_umkm'        => $request->nama_umkm,
            'deskripsi'        => $request->deskripsi,
            'alamat'           => $request->alamat,
            'no_whatsapp'      => $request->no_whatsapp,
            'instagram'        => $request->instagram,
            'status_verifikasi'=> 'menunggu', // Reset ke menunggu saat edit
        ]);

        // Upload foto baru (opsional)
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = 'umkm_' . $umkm->id_umkm . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $namaFile);

            $umkm->fotoUmkms()->create([
                'nama_file'  => $namaFile,
                'keterangan' => 'Foto utama usaha',
            ]);
        }

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil diperbarui! Menunggu verifikasi ulang admin.');
    }
}