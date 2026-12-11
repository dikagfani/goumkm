<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\UMKM;
use App\Models\Kategori;
use App\Models\Langganan;
use App\Models\PaketLangganan;
use App\Models\FotoUMKM;
use App\Models\Pembayaran;
use Carbon\Carbon;

class UMKMController extends Controller
{
    // ── RINGKASAN (Dashboard Utama) ────────────────────────
    public function dashboard()
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');

        $langgananAktif = $umkm->langganans()
            ->where('status_langganan', 'aktif')
            ->where('tanggal_berakhir', '>=', Carbon::today())
            ->first();

        return view('umkm.dashboard', compact('umkm', 'langgananAktif'));
    }

    // ── PROFIL UMKM ────────────────────────────────────────
    public function profil()
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');
        $kategoris = Kategori::all();
        return view('umkm.profil', compact('umkm', 'kategoris'));
    }

    public function updateProfil(Request $request)
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');

        $request->validate([
            'nama_umkm'   => 'required|string|max:150',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'deskripsi'   => 'nullable|string',
            'alamat'      => 'nullable|string',
            'no_whatsapp' => 'nullable|string|max:20',
            'instagram'   => 'nullable|string|max:100',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $umkm->update([
            'id_kategori'      => $request->id_kategori,
            'nama_umkm'        => $request->nama_umkm,
            'deskripsi'        => $request->deskripsi,
            'alamat'           => $request->alamat,
            'no_whatsapp'      => $request->no_whatsapp,
            'instagram'        => $request->instagram,
            'status_verifikasi' => 'menunggu',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = 'umkm_' . $umkm->id_umkm . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $namaFile);

            $umkm->fotoUmkms()->create([
                'nama_file'  => $namaFile,
                'keterangan' => 'Foto utama',
            ]);
        }

        return back()->with('success', 'Profil diperbarui! Menunggu verifikasi ulang admin.');
    }

    // ── GALERI FOTO ────────────────────────────────────────
    public function galeri()
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');
        $fotoList = $umkm->fotoUmkms()->latest()->get();
        return view('umkm.galeri', compact('umkm', 'fotoList'));
    }

    public function uploadFoto(Request $request)
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');

        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $file = $request->file('foto');
        $namaFile = 'umkm_' . $umkm->id_umkm . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/foto'), $namaFile);

        $umkm->fotoUmkms()->create([
            'nama_file'  => $namaFile,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function hapusFoto($id)
    {
        $umkm = $this->umkmSaya();
        $foto = FotoUMKM::where('id_umkm', $umkm->id_umkm)->findOrFail($id);

        $path = public_path('uploads/foto/' . $foto->nama_file);
        if (file_exists($path)) unlink($path);

        $foto->delete();
        return back()->with('success', 'Foto dihapus.');
    }

    // ── LANGGANAN ──────────────────────────────────────────
    public function langganan()
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');

        $langgananAktif = $umkm->langganans()
            ->where('status_langganan', 'aktif')
            ->where('tanggal_berakhir', '>=', Carbon::today())
            ->first();

        $paket = PaketLangganan::where('status_paket', 'aktif')->get();

        // Ambil pembayaran terakhir yang masih menunggu (untuk display QR)
        $pembayaranPending = null;
        if ($langgananAktif) {
            $pembayaranPending = $langgananAktif->pembayarans()
                ->where('status_pembayaran', 'menunggu')
                ->latest()
                ->first();
        }

        return view('umkm.langganan', compact('umkm', 'langgananAktif', 'paket', 'pembayaranPending'));
    }

    public function storeLangganan(Request $request)
    {
        $umkm = $this->umkmSaya();
        if (!$umkm) return redirect()->route('umkm.create');

        $request->validate([
            'id_paket' => 'required|exists:paket_langganans,id_paket',
            'bukti'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $paket = PaketLangganan::findOrFail($request->id_paket);
        $mulai = Carbon::today();
        $akhir = $mulai->copy()->addMonths($paket->durasi);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $umkm, $paket, $mulai, $akhir) {
            $langganan = Langganan::create([
                'id_umkm' => $umkm->id_umkm,
                'id_paket' => $paket->id_paket,
                'tanggal_mulai' => $mulai,
                'tanggal_berakhir' => $akhir,
                'status_langganan' => 'menunggu',
            ]);

            $file = $request->file('bukti');
            $nama = 'bukti_' . $langganan->id_langganan . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti'), $nama);

            Pembayaran::create([
                'id_langganan' => $langganan->id_langganan,
                'tanggal_pembayaran' => $mulai,
                'jumlah_pembayaran' => $paket->harga,
                'bukti_pembayaran' => $nama,
                'status_pembayaran' => 'menunggu',
            ]);
        });

        return back()->with('success', 'Bukti pembayaran terkirim! Menunggu verifikasi admin.');
    }

    // ── HELPER ─────────────────────────────────────────────
    private function umkmSaya()
    {
        return UMKM::where('id_user', Session::get('user_id'))->first();
    }

    // ── METHOD LAMA (daftar-umkm, edit-profil) — HAPUS ATAU BIARKAN ──
    // Method create() dan store() lama bisa dihapus karena sudah digantikan
    // oleh flow wizard di AuthController. Tapi biarkan jika masih dipakai.
}
