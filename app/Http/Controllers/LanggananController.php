<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\UMKM;
use App\Models\PaketLangganan;
use App\Models\Langganan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class LanggananController extends Controller
{
    private function umkmSaya()
    {
        return UMKM::where('id_user', Session::get('user_id'))->first();
    }

    public function index()
    {
        if (!$this->umkmSaya()) return redirect()->route('umkm.create'); // belum ada profil → balik Step 2
        $paket = PaketLangganan::where('status_paket','aktif')->get();
        return view('umkm.langganan', compact('paket'));
    }

    public function store(Request $request)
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

        DB::transaction(function () use ($request, $umkm, $paket, $mulai, $akhir) {
            $langganan = Langganan::create([
                'id_umkm' => $umkm->id_umkm, 'id_paket' => $paket->id_paket,
                'tanggal_mulai' => $mulai, 'tanggal_berakhir' => $akhir,
                'status_langganan' => 'menunggu',
            ]);
            $file = $request->file('bukti');
            $nama = 'bukti_'.$langganan->id_langganan.'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti'), $nama);
            Pembayaran::create([
                'id_langganan' => $langganan->id_langganan,
                'tanggal_pembayaran' => $mulai, 'jumlah_pembayaran' => $paket->harga,
                'bukti_pembayaran' => $nama, 'status_pembayaran' => 'menunggu',
            ]);
        });

        return redirect()->route('umkm.dashboard')
            ->with('success','Permintaan langganan terkirim! Menunggu verifikasi pembayaran oleh admin.');
    }

    public function skip()
    {
        return redirect()->route('umkm.dashboard')
            ->with('info','Langganan dilewati. Anda dapat mengaktifkannya kapan saja dari dashboard.');
    }
}