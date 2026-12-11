<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UMKM;
use App\Models\Kategori;
use App\Models\Langganan;
use App\Models\Pembayaran;

class AdminController extends Controller
{
    /**
     * Dashboard Admin: statistik umum
     */
    public function index()
    {
        $stats = [
            'total_umkm'        => UMKM::count(),
            'umkm_menunggu'     => UMKM::where('status_verifikasi', 'menunggu')->count(),
            'umkm_terverifikasi' => UMKM::where('status_verifikasi', 'terverifikasi')->count(),
            'total_kategori'    => Kategori::count(),
            'bayar_menunggu'    => Pembayaran::where('status_pembayaran', 'menunggu')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * List UMKM yang menunggu verifikasi
     */
    public function verifikasiUMKM()
    {
        $umkms = UMKM::where('status_verifikasi', 'menunggu')
            ->with(['user', 'kategori', 'fotoUmkms'])
            ->latest()
            ->get();

        return view('admin.verifikasi-umkm', compact('umkms'));
    }

    /**
     * Approve UMKM
     */
    public function approveUMKM($id)
    {
        $umkm = UMKM::findOrFail($id);
        $umkm->update(['status_verifikasi' => 'terverifikasi']);

        return redirect()->back()
            ->with('success', "UMKM '{$umkm->nama_umkm}' berhasil diverifikasi!");
    }

    /**
     * Reject UMKM
     */
    public function rejectUMKM($id)
    {
        $umkm = UMKM::findOrFail($id);
        $umkm->update(['status_verifikasi' => 'ditolak']);

        return redirect()->back()
            ->with('error', "UMKM '{$umkm->nama_umkm}' ditolak.");
    }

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
        $pembayaran = Pembayaran::with('langganan')->findOrFail($id);
        $langganan  = $pembayaran->langganan;
        $paket      = $langganan->paketLangganan;

        \Illuminate\Support\Facades\DB::transaction(function () use ($pembayaran, $langganan, $paket) {
            // 1. Tandai pembayaran berhasil
            $pembayaran->update(['status_pembayaran' => 'berhasil']);

            // 2. Aktifkan langganan & hitung tanggal berakhir dari durasi paket
            $mulai = \Carbon\Carbon::today();
            $akhir = $mulai->copy()->addMonths($paket->durasi);
            $langganan->update([
                'tanggal_mulai'    => $mulai,
                'tanggal_berakhir' => $akhir,
                'status_langganan' => 'aktif',
            ]);
        });

        return back()->with('success', "Langganan '{$langganan->umkm->nama_umkm}' aktif sampai {$akhir->format('d M Y')}.");
    }

    public function rejectPembayaran($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update(['status_pembayaran' => 'ditolak']);

        return back()->with('error', 'Pembayaran ditolak. UMKM dapat upload ulang.');
    }
}
