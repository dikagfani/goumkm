<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UMKM;
use App\Models\Kategori;
use Illuminate\Support\Facades\File;

class UMKMSampleSeeder extends Seeder
{
    public function run(): void
    {
        $kuliner  = Kategori::where('nama_kategori', 'Kuliner')->first();
        $fashion  = Kategori::where('nama_kategori', 'Fashion')->first();
        $kerajinan = Kategori::where('nama_kategori', 'Kerajinan')->first();
        $pemilik  = User::where('role', 'umkm')->first();

        $folderSumber  = public_path('images/dummy');
        $folderTujuan  = public_path('uploads/foto');

        if (!File::exists($folderTujuan)) {
            File::makeDirectory($folderTujuan, 0755, true);
        }

        $data = [
            ['Sambel Bu Tini',              $kuliner,   'Sambel rumahan level pedas, sudah 5 tahun melayani pelanggan.', 'Jl. Mekar No. 12',    '081234567801', 'sambelbutini',  'terverifikasi', 'umkm1.jpg'],
            ['Batik Cantika',               $fashion,   'Batik tulis motif khas, cocok untuk seragam & acara formal.',   'Jl. Batik Raya No. 8', '081234567802', 'batikcantika',  'terverifikasi', 'umkm2.jpg'],
            ['Kerajinan Rotan Mas Joko',    $kerajinan, 'Keranjang & tas rotan handmade untuk ekspor.',                   'Jl. Industri No. 3',   '081234567803', 'rotanmasjoko',  'terverifikasi', 'umkm3.jpg'],
            ['Kopi Senja',                  $kuliner,   'Kopi susu gula aren kekinian, tempat nongkrong asik.',           'Jl. Sunset No. 21',    '081234567804', 'kopisenja',     'terverifikasi', 'umkm4.jpg'],
            ['Catering Berkah',             $kuliner,   'Katering harian & paket acara. (Masih menunggu verifikasi)',    'Jl. Rasa No. 5',       '081234567805', 'cateringberkah', 'menunggu',      'umkm5.jpg'],
        ];

        foreach ($data as $d) {
            $umkm = UMKM::create([
                'id_user' => $pemilik->id_user,
                'id_kategori' => $d[1]->id_kategori,
                'nama_umkm' => $d[0],
                'deskripsi' => $d[2],
                'alamat' => $d[3],
                'no_whatsapp' => $d[4],
                'instagram' => $d[5],
                'status_verifikasi' => $d[6],
            ]);

            // Copy gambar dummy ke uploads/foto/ agar view bisa menemukannya
            $namaFoto = $d[7];
            $pathSumber = $folderSumber . '/' . $namaFoto;

            if (File::exists($pathSumber)) {
                // Salin (overwrite jika sudah ada dari seed sebelumnya)
                File::copy($pathSumber, $folderTujuan . '/' . $namaFoto);

                $umkm->fotoUmkms()->create([
                    'nama_file'  => $namaFoto,
                    'keterangan' => 'Foto utama',
                ]);
            }
        }
    }
}
