<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UMKM;
use App\Models\Kategori;
use App\Models\Langganan;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    //DASHBOARD ADMIN
    public function index()
    {
        $stats = [
            'total_umkm'         => UMKM::count(),
            'umkm_menunggu'      => UMKM::where('status_verifikasi', 'menunggu')->count(),
            'umkm_terverifikasi' => UMKM::where('status_verifikasi', 'terverifikasi')->count(),
            'umkm_ditolak'       => UMKM::where('status_verifikasi', 'ditolak')->count(),
            'total_kategori'     => Kategori::count(),
            'bayar_menunggu'     => Pembayaran::where('status_pembayaran', 'menunggu')->count(),
            'langganan_aktif'    => Langganan::where('status_langganan', 'aktif')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }


    //VERIFIKASI UMKM (T06)
    public function verifikasiUMKM()
    {
        $umkms = UMKM::where('status_verifikasi', 'menunggu')
            ->with(['user', 'kategori', 'fotoUmkms'])
            ->latest()
            ->get();

        return view('admin.verifikasi-umkm', compact('umkms'));
    }

    public function approveUMKM($id)
    {
        $umkm = UMKM::findOrFail($id);
        $umkm->update(['status_verifikasi' => 'terverifikasi']);

        return redirect()->back()
            ->with('success', "UMKM '{$umkm->nama_umkm}' berhasil diverifikasi!");
    }

    public function rejectUMKM($id)
    {
        $umkm = UMKM::findOrFail($id);
        $umkm->update(['status_verifikasi' => 'ditolak']);

        return redirect()->back()
            ->with('error', "UMKM '{$umkm->nama_umkm}' ditolak.");
    }

    //VERIFIKASI PEMBAYARAN (T05)
    public function verifikasiPembayaran()
    {
        $pembayarans = Pembayaran::where('status_pembayaran', 'menunggu')
            ->with(['langganan.umkm.user', 'langganan.paketLangganan'])
            ->latest()
            ->get();

        return view('admin.verifikasi-pembayaran', compact('pembayarans'));
    }

    public function approvePembayaran($id)
    {
        $pembayaran = Pembayaran::with('langganan.paketLangganan')->findOrFail($id);
        $langganan  = $pembayaran->langganan;
        $paket      = $langganan->paketLangganan;

        //Hitung tanggal di LUAR closure agar bisa dipakai di pesan sukses
        $mulai = Carbon::today();
        $akhir = $mulai->copy()->addMonths($paket->durasi);

        DB::transaction(function () use ($pembayaran, $langganan, $mulai, $akhir) {
            // 1. Tandai pembayaran berhasil
            $pembayaran->update(['status_pembayaran' => 'berhasil']);

            // 2. Aktifkan langganan dengan tanggal yang sudah dihitung
            $langganan->update([
                'tanggal_mulai'    => $mulai,
                'tanggal_berakhir' => $akhir,
                'status_langganan' => 'aktif',
            ]);
        });

        return back()->with('success', "Langganan '{$langganan->umkm->nama_umkm}' aktif sampai " . $akhir->format('d M Y'));
    }

    public function rejectPembayaran($id)
    {
        $pembayaran = Pembayaran::with('langganan')->findOrFail($id);

        // 1. Tandai pembayaran ditolak
        $pembayaran->update(['status_pembayaran' => 'ditolak']);

        // 2. Sinkronkan: tolak juga langganannya
        $pembayaran->langganan->update(['status_langganan' => 'ditolak']);

        return back()->with('error', 'Pembayaran ditolak. UMKM dapat upload ulang bukti transfer.');
    }

    public function kelolaUMKM()
    {
        $umkms = UMKM::with(['kategori', 'langganans.paketLangganan', 'fotoUmkms'])->latest()->get();
        return view('admin.kelola-umkm', compact('umkms'));
    }

    public function detailUMKM($id)
    {
        $umkms = UMKM::with(['kategori', 'langganans.paketLangganan', 'fotoUmkms'])->latest()->get();

        //Pisahkan eager loading: paketLangganan dan pembayarans adalah "saudara", bukan parent-child
        $selectedUmkm = UMKM::with([
            'kategori',
            'langganans.paketLangganan',
            'langganans.pembayarans',   //pembayarans dari Langganan, bukan PaketLangganan
            'fotoUmkms',
        ])->findOrFail($id);

        return view('admin.kelola-umkm', compact('umkms', 'selectedUmkm'));
    }

    public function lihatBukti($filename)
    {
        $user = Session::get('user_id');
        $role = Session::get('role');

        // Validasi nama file
        if (!preg_match('/^bukti_[0-9]+_[0-9]+\.(jpg|jpeg|png|pdf)$/', $filename)) {
            abort(400, 'Nama file tidak valid.');
        }

        // Cari data pembayaran
        $pembayaran = Pembayaran::where('bukti_pembayaran', $filename)->first();
        if (!$pembayaran) {
            abort(404, 'Bukti tidak ditemukan.');
        }

        // Cek hak akses
        if ($role === 'admin') {
            // Admin boleh lihat semua
        } elseif ($role === 'umkm') {
            $umkmSaya = UMKM::where('id_user', $user)->first();
            $pemilikLangganan = $pembayaran->langganan->umkm;
            if (!$umkmSaya || $pemilikLangganan->id_umkm !== $umkmSaya->id_umkm) {
                abort(403, 'Anda tidak memiliki akses ke bukti ini.');
            }
        } else {
            abort(403, 'Akses ditolak. Silakan login.');
        }

        // Serve file dari storage private
        $path = storage_path('app/private/bukti/' . $filename);
        if (!file_exists($path)) {
            abort(404, 'File fisik tidak ditemukan.');
        }

        $mime = str_ends_with($filename, '.pdf') ? 'application/pdf' : 'image/jpeg';
        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function hapusUMKM($id)
    {
        $umkm = UMKM::with(['langganans.pembayarans', 'fotoUmkms'])->findOrFail($id);

        DB::transaction(function () use ($umkm) {
            // 1. Hapus file bukti transfer (storage private)
            foreach ($umkm->langganans as $lg) {
                foreach ($lg->pembayarans as $pay) {
                    $bukti = storage_path('app/bukti/' . $pay->bukti_pembayaran);
                    if (file_exists($bukti)) unlink($bukti);
                }
                $lg->pembayarans()->delete();   // hapus pembayaran
            }
            // 2. Hapus langganan
            $umkm->langganans()->delete();

            // 3. Hapus file foto (public)
            foreach ($umkm->fotoUmkms as $foto) {
                $path = public_path('uploads/foto/' . $foto->nama_file);
                if (file_exists($path)) unlink($path);
            }
            // 4. Hapus foto
            $umkm->fotoUmkms()->delete();

            // 5. Hapus UMKM
            $umkm->delete();
        });

        return redirect()->route('admin.kelola.umkm')
            ->with('success', "UMKM '{$umkm->nama_umkm}' dan seluruh datanya telah dihapus.");
    }
}
