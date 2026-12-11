<?php

namespace App\Http\Controllers;

use App\Models\UMKM;
use App\Models\Kategori;
use Illuminate\Support\Facades\Session;

class PortalController extends Controller
{
    public function index()
    {
        $query = UMKM::where('status_verifikasi', 'terverifikasi')
            ->with(['kategori', 'fotoUmkms']);

        // Filter kategori
        if (request('kategori')) {
            $query->where('id_kategori', request('kategori'));
        }

        // Filter search
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_umkm', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $umkms = $query->latest()->get();

        // Tandai premium
        $today = \Carbon\Carbon::today();
        $umkms->each(function ($umkm) use ($today) {
            $umkm->is_premium = $umkm->langganans()
                ->where('status_langganan', 'aktif')
                ->where('tanggal_berakhir', '>=', $today)
                ->exists();
        });

        // Sortir: premium di atas
        $umkms = $umkms->sortByDesc('is_premium')
            ->sortByDesc('created_at')
            ->values();

        // Paginate
        $perPage = 16; // 4 kolom x 4 baris
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $umkms->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $umkms = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $umkms->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $kategoris = \App\Models\Kategori::all();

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
