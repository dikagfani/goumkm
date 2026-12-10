<?php

return [
    'nama_aplikasi' => 'UMKMGo',
    'wa_konsultasi' => env('WA_KONSULTASI', '6281234567890'), // nomor admin/platform
    'deskripsi_layanan' => [
        [
            'nama' => 'Jasa Edit Logo',
            'deskripsi' => 'Desain & redesign logo profesional untuk identitas usaha Anda.',
            'estimasi' => 'Mulai Rp150.000',
            'emoji' => '🎨',
        ],
        [
            'nama' => 'Pembuatan Katalog Digital',
            'deskripsi' => 'Katalog produk menarik siap dibagikan via WhatsApp & Instagram.',
            'estimasi' => 'Mulai Rp200.000',
            'emoji' => '📖',
        ],
        [
            'nama' => 'Premium Listing',
            'deskripsi' => 'UMKM Anda tampil di posisi paling atas pada katalog publik.',
            'estimasi' => 'Rp50.000/bulan',
            'emoji' => '⭐',
        ],
        [
            'nama' => 'Konsultasi Digitalisasi',
            'deskripsi' => 'Pendampingan mengelola media sosial & katalog usaha.',
            'estimasi' => 'Gratis untuk UMKM terdaftar',
            'emoji' => '💬',
        ],
    ],
];