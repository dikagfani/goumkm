<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UMKM;
use App\Models\Kategori;
use Illuminate\Support\Facades\Session;

class PortalController extends Controller
{
    // LANDING PAGE (Beranda)
    public function index()
    {
        // 6 kategori teratas
        $kategoris = Kategori::withCount('umkms')
            ->orderByDesc('umkms_count')
            ->limit(6)
            ->get();

        // 3 UMKM terverifikasi terbaru (untuk section "UMKM Terbaru")
        $umkmsTerbaru = UMKM::where('status_verifikasi', 'terverifikasi')
            ->with(['kategori', 'fotoUmkms'])
            ->latest()
            ->limit(3)
            ->get();

        // Tandai premium
        $today = \Carbon\Carbon::today();
        $umkmsTerbaru->each(function ($umkm) use ($today) {
            $umkm->is_premium = $umkm->langganans()
                ->where('status_langganan', 'aktif')
                ->where('tanggal_berakhir', '>=', $today)
                ->exists();
        });

        $umkmsTerbaru = $umkmsTerbaru->sort(function ($a, $b) {
            if ($a->is_premium === $b->is_premium) {
                return $b->created_at <=> $a->created_at;
            }

            return $b->is_premium <=> $a->is_premium;
        })->values();

        // 2 layanan unggulan (ambil dari config, index 0 & 2 = Edit Logo & Premium)
        $layananUnggulan = collect(config('umkmgo.deskripsi_layanan'))
            ->only([0, 2])
            ->values();

        return view('portal.index', compact('kategoris', 'umkmsTerbaru', 'layananUnggulan'));
    }

    //KATALOG UMKM (dengan search & filter)
    public function katalog()
    {
        $query = UMKM::where('status_verifikasi', 'terverifikasi')
            ->with(['kategori', 'fotoUmkms']);

        if (request('kategori')) {
            $query->where('id_kategori', request('kategori'));
        }

        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_umkm', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $umkms = $query->latest()->get();

        $today = \Carbon\Carbon::today();
        $umkms->each(function ($umkm) use ($today) {
            $umkm->is_premium = $umkm->langganans()
                ->where('status_langganan', 'aktif')
                ->where('tanggal_berakhir', '>=', $today)
                ->exists();
        });

        $umkms = $umkms->sort(function ($a, $b) {
            if ($a->is_premium === $b->is_premium) {
                return $b->created_at <=> $a->created_at;
            }

            return $b->is_premium <=> $a->is_premium;
        })->values();


        $perPage = 16;
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $umkms->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $umkms = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $umkms->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $kategoris = Kategori::all();

        return view('portal.katalog', compact('umkms', 'kategoris'));
    }

    //DETAIL UMKM
    public function detail($id)
    {
        $umkm = UMKM::where('id_umkm', $id)
            ->where('status_verifikasi', 'terverifikasi')
            ->with(['kategori', 'fotoUmkms'])
            ->firstOrFail();

        $isUMKM = Session::has('user_id') && Session::get('role') === 'umkm';

        return view('portal.detail', compact('umkm', 'isUMKM'));
    }

    //LAYANAN (dengan modal popup)
    public function layanan()
    {
        $layanan = config('umkmgo.deskripsi_layanan');
        $isUMKM = Session::has('user_id') && Session::get('role') === 'umkm';

        return view('portal.layanan', compact('layanan', 'isUMKM'));
    }
}
