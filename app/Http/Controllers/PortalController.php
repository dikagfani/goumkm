<?php

namespace App\Http\Controllers;

use App\Models\UMKM;
use App\Models\Kategori;
use Illuminate\Support\Facades\Session;

class PortalController extends Controller
{
    public function index()
    {
        // Hanya tampilkan UMKM yang sudah terverifikasi
        $umkms = UMKM::where('status_verifikasi', 'terverifikasi')
            ->when(request('kategori'), fn($q) => $q->where('id_kategori', request('kategori')))
            ->with(['kategori', 'fotoUmkms'])
            ->leftJoin('langganans', function ($join) {
                $join->on('umkms.id_umkm', '=', 'langganans.id_umkm')
                    ->where('langganans.status_langganan', '=', 'aktif')
                    ->where('langganans.tanggal_berakhir', '>=', \Carbon\Carbon::today());
            })
            ->select('umkms.*', \Illuminate\Support\Facades\DB::raw('CASE WHEN langganans.id_langganan IS NOT NULL THEN 1 ELSE 0 END as is_premium'))
            ->orderByDesc('is_premium')   // ⬅️ Premium di atas
            ->orderByDesc('umkms.created_at')
            ->paginate(12);

        $kategoris = Kategori::all();

        return view('portal.index', compact('umkms', 'kategoris'));
    }

    public function detail($id)
    {
        $umkm = UMKM::where('id_umkm', $id)
            ->where('status_verifikasi', 'terverifikasi')
            ->with(['kategori', 'fotoUmkms'])
            ->firstOrFail();

        // Cek apakah user sudah login sebagai UMKM
        $isUMKM = Session::has('user_id') && Session::get('role') === 'umkm';

        return view('portal.detail', compact('umkm', 'isUMKM'));
    }

    public function layanan()
    {
        // Daftar layanan UMKMGo (edit logo, katalog, dll)
        $layanan = [
            [
                'nama' => 'Jasa Edit Logo',
                'deskripsi' => 'Desain logo profesional untuk usaha Anda',
                'harga' => 'Mulai dari Rp 150.000'
            ],
            [
                'nama' => 'Pembuatan Katalog Digital',
                'deskripsi' => 'Katalog produk digital yang menarik',
                'harga' => 'Mulai dari Rp 200.000'
            ],
            [
                'nama' => 'Premium Listing',
                'deskripsi' => 'Tampilkan UMKM Anda di posisi paling atas',
                'harga' => 'Rp 50.000/bulan'
            ]
        ];

        $isUMKM = Session::has('user_id') && Session::get('role') === 'umkm';

        return view('portal.layanan', compact('layanan', 'isUMKM'));
    }
}
