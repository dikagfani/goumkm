@extends('layouts.app')
@section('title', 'UMKMGo | Pusat Digitalisasi UMKM')

@section('content')
{{-- ═══════════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════════ --}}
<section class="bg-gray-50 py-20">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h1 class="text-5xl md:text-6xl font-bold text-gray-900 leading-tight">
        Wujudkan UMKM<br>Go Digital
      </h1>
      <p class="text-gray-600 mt-6 text-lg leading-relaxed">
        Platform terintegrasi untuk mempromosikan usaha lokal dan mengakses layanan digitalisasi profesional.
      </p>
      <div class="flex gap-3 mt-8">
        <a href="{{ route('register') }}" class="bg-maroon-700 hover:bg-maroon-800 text-white px-6 py-3 rounded-full font-semibold transition">
          Daftarkan UMKM
        </a>
        <a href="{{ route('katalog') }}" class="bg-white border border-gray-300 hover:border-maroon-700 text-gray-900 px-6 py-3 rounded-full font-semibold transition">
          Jelajahi Katalog
        </a>
      </div>
    </div>
    <div class="rounded-2xl overflow-hidden aspect-[4/3]">
      <img src="{{ asset('images/hero/hero-umkm.webp') }}"
        alt="Digitalisasi UMKM"
        class="w-full h-full object-cover">
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     KATEGORI USAHA
═══════════════════════════════════════════════════════ --}}
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center text-gray-900 mb-10">Kategori Usaha</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
      @foreach ($kategoris as $k)
      <a href="{{ route('katalog', ['kategori' => $k->id_kategori]) }}"
        class="bg-gray-100 hover:bg-maroon-50 hover:border-maroon-300 border border-transparent rounded-xl p-6 transition group">
        <h3 class="font-bold text-gray-900 group-hover:text-maroon-700">{{ $k->nama_kategori }}</h3>
        <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $k->deskripsi ?: 'Lihat semua UMKM di kategori ini' }}</p>
      </a>
      @endforeach
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     UMKM TERBARU
═══════════════════════════════════════════════════════ --}}
<section class="py-20 bg-gray-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-10">
      <p class="text-gray-500 text-sm uppercase tracking-wide">Terbaru & Terverifikasi</p>
      <h2 class="text-3xl font-bold text-gray-900 mt-1">UMKM Pilihan</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
      @foreach ($umkmsTerbaru as $umkm)
      <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="aspect-[4/3] bg-gray-200 overflow-hidden">
          @if ($umkm->fotoUmkms->isNotEmpty())
          <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
            alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
          @else
          <div class="w-full h-full flex items-center justify-center text-5xl">|</div>
          @endif
        </div>
        <div class="p-5 flex-1 flex flex-col">
          @if ($umkm->is_premium)
          <span class="inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full w-max mb-2">
            Rekomendasi
          </span>
          @endif
          <h3 class="font-bold text-gray-900">{{ $umkm->nama_umkm }}</h3>
          <p class="text-sm text-gray-500 mt-1 line-clamp-2 flex-1">{{ $umkm->deskripsi }}</p>
          <a href="{{ route('umkm.detail', $umkm->id_umkm) }}"
            class="mt-4 bg-maroon-700 hover:bg-maroon-800 text-white text-sm font-semibold px-4 py-2 rounded-full self-start transition">
            Selengkapnya
          </a>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-10">
      <a href="{{ route('katalog') }}" class="inline-block text-maroon-700 font-semibold hover:underline">
        Lihat Semua UMKM →
      </a>
    </div>
  </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     LAYANAN UNGGULAN
═══════════════════════════════════════════════════════ --}}
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-10">
      <p class="text-gray-500 text-sm uppercase tracking-wide">Untuk Pelaku UMKM</p>
      <h2 class="text-3xl font-bold text-gray-900 mt-1">Layanan Unggulan</h2>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      @foreach ($layananUnggulan as $layanan)
      <div class="bg-gray-50 rounded-2xl p-8 flex flex-col md:flex-row gap-6 items-start">
        <div class="bg-white rounded-xl aspect-square w-full md:w-48 overflow-hidden flex-shrink-0">
          <img src="{{ asset('images/layanan/' . $layanan['gambar']) }}"
            alt="{{ $layanan['nama'] }}"
            class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
          <h3 class="text-2xl font-bold text-gray-900">{{ $layanan['nama'] }}</h3>
          <p class="text-gray-600 mt-3 leading-relaxed">{{ $layanan['deskripsi'] }}</p>
          <p class="font-bold text-maroon-700 mt-4">{{ $layanan['estimasi'] }}</p>
          <a href="{{ route('layanan') }}" class="inline-block mt-4 text-maroon-700 font-semibold hover:underline">
            Pelajari Selengkapnya →
          </a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection