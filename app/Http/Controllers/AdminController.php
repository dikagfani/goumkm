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
            'umkm_terverifikasi'=> UMKM::where('status_verifikasi', 'terverifikasi')->count(),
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
}