<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\PaketLangganan;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat akun Admin
        User::create([
            'nama'     => 'Admin UMKMGo',
            'email'    => 'admin@umkmgo.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'created_at' => now(),
        ]);

        // 2. Buat akun UMKM dummy (untuk demo login)
        User::create([
            'nama'     => 'Budi Santoso',
            'email'    => 'umkm@umkmgo.com',
            'password' => Hash::make('umkm123'),
            'role'     => 'umkm',
            'created_at' => now(),
        ]);

        // 3. Seed Kategori
        $kategoris = [
            ['nama_kategori' => 'Kuliner',      'deskripsi' => 'Usaha makanan dan minuman'],
            ['nama_kategori' => 'Fashion',      'deskripsi' => 'Pakaian dan aksesoris'],
            ['nama_kategori' => 'Kerajinan',    'deskripsi' => 'Produk handmade dan seni'],
            ['nama_kategori' => 'Jasa',         'deskripsi' => 'Layanan jasa profesional'],
            ['nama_kategori' => 'Agribisnis',   'deskripsi' => 'Produk pertanian dan peternakan'],
        ];
        foreach ($kategoris as $k) {
            Kategori::create($k);
        }

        // 4. Seed Paket Premium (untuk fitur langganan tampil di atas)
        PaketLangganan::create([
            'nama_paket'  => 'Premium Bulanan',
            'harga'       => 50000,
            'durasi'      => 1,
            'status_paket'=> 'aktif',
        ]);
        PaketLangganan::create([
            'nama_paket'  => 'Premium Tahunan',
            'harga'       => 500000,
            'durasi'      => 12,
            'status_paket'=> 'aktif',
        ]);
    }
}