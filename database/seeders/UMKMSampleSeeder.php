<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UMKM;
use App\Models\Kategori;

class UMKMSampleSeeder extends Seeder
{
    public function run(): void
    {
        $kuliner  = Kategori::where('nama_kategori', 'Kuliner')->first();
        $fashion  = Kategori::where('nama_kategori', 'Fashion')->first();
        $kerajinan= Kategori::where('nama_kategori', 'Kerajinan')->first();
        $pemilik  = User::where('role', 'umkm')->first();

        $data = [
            ['Sambel Bu Tini', $kuliner, 'Sambel rumahan level pedas, sudah 5 tahun melayani pelanggan.', 'Jl. Mekar No. 12', '081234567801', 'sambelbutini', 'terverifikasi'],
            ['Batik Cantika', $fashion, 'Batik tulis motif khas, cocok untuk seragam & acara formal.', 'Jl. Batik Raya No. 8', '081234567802', 'batikcantika', 'terverifikasi'],
            ['Kerajinan Rotan Mas Joko', $kerajinan, 'Keranjang & tas rotan handmade untuk ekspor.', 'Jl. Industri No. 3', '081234567803', 'rotanmasjoko', 'terverifikasi'],
            ['Kopi Senja', $kuliner, 'Kopi susu gula aren kekinian, tempat nongkrong asik.', 'Jl. Sunset No. 21', '081234567804', 'kopisenja', 'terverifikasi'],
            ['Catering Berkah', $kuliner, 'Katering harian & paket acara. (Masih menunggu verifikasi admin)', 'Jl. Rasa No. 5', '081234567805', 'cateringberkah', 'menunggu'],
        ];

        foreach ($data as $d) {
            UMKM::create([
                'id_user' => $pemilik->id_user,
                'id_kategori' => $d[1]->id_kategori,
                'nama_umkm' => $d[0],
                'deskripsi' => $d[2],
                'alamat' => $d[3],
                'no_whatsapp' => $d[4],
                'instagram' => $d[5],
                'status_verifikasi' => $d[6],
            ]);
        }
    }
}