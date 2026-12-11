@extends('layouts.app')
@section('title', 'Beranda — UMKMGo')

@section('content')
{{-- HERO SECTION (gambar kiri, teks kanan) --}}
<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
    <div class="bg-gray-200 rounded-2xl aspect-[4/3] flex items-center justify-center text-6xl order-2 md:order-1">
      🏪
    </div>
    <div class="order-1 md:order-2">
      <h1 class="text-5xl font-bold text-gray-900 leading-tight">
        Temukan UMKM Terbaik<br>di Sekitar Anda
      </h1>
      <p class="text-gray-600 mt-4 leading-relaxed">
        Katalog terkurasi & terverifikasi. Jelajahi usaha lokal, lalu pesan layanan digitalisasi untuk usaha Anda.
      </p>
    </div>
  </div>
</section>

{{-- SEARCH & GRID --}}
<section class="bg-gray-50 py-16">
  <div class="max-w-6xl mx-auto px-6">
    {{-- Search Bar --}}
    <form method="GET" action="{{ route('home') }}" class="max-w-xl mx-auto mb-8">
      <div class="relative">
        <input type="text" name="search" value="{{ request('search') }}"
          placeholder="Cari UMKM"
          class="w-full bg-white border border-gray-200 rounded-full pl-12 pr-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </form>

    {{-- Filter Kategori + Pagination Arrows --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('home') }}"
          class="px-4 py-2 rounded-full text-sm {{ !request('kategori') ? 'bg-maroon-700 text-white' : 'bg-white border hover:border-maroon-400' }}">
          Semua
        </a>
        @foreach ($kategoris as $k)
        <a href="{{ route('home', ['kategori' => $k->id_kategori]) }}"
          class="px-4 py-2 rounded-full text-sm {{ request('kategori') == $k->id_kategori ? 'bg-maroon-700 text-white' : 'bg-white border hover:border-maroon-400' }}">
          {{ $k->nama_kategori }}
        </a>
        @endforeach
      </div>

      {{-- Pagination Arrows --}}
      <div class="flex items-center gap-2">
        @if ($umkms->onFirstPage())
        <span class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 text-gray-300 cursor-not-allowed">←</span>
        @else
        <a href="{{ $umkms->previousPageUrl() }}"
          class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 hover:border-maroon-500 hover:text-maroon-700 transition">←</a>
        @endif
        @if ($umkms->hasMorePages())
        <a href="{{ $umkms->nextPageUrl() }}"
          class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 hover:border-maroon-500 hover:text-maroon-700 transition">→</a>
        @else
        <span class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 text-gray-300 cursor-not-allowed">→</span>
        @endif
      </div>
    </div>

    {{-- GRID UMKM (4 kolom) --}}
    @if ($umkms->isEmpty())
    <div class="bg-white rounded-2xl p-12 text-center text-gray-400">
      <p>Tidak ada UMKM yang ditemukan.</p>
    </div>
    @else
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
      @foreach ($umkms as $umkm)
      <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col">
        {{-- Foto --}}
        <div class="aspect-square bg-gray-200 overflow-hidden">
          @if ($umkm->fotoUmkms->isNotEmpty())
          <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
            alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
          @else
          <div class="w-full h-full flex items-center justify-center text-4xl">🏪</div>
          @endif
        </div>

        {{-- Konten --}}
        <div class="p-4 flex-1 flex flex-col">
          {{-- Badge Premium --}}
          @if ($umkm->is_premium ?? false)
          <span class="inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full w-max mb-1">
            ⭐ PREMIUM
          </span>
          @endif
          <h3 class="font-bold text-gray-900 truncate">{{ $umkm->nama_umkm }}</h3>
          <p class="text-sm text-gray-500 line-clamp-2 flex-1 mt-1">{{ $umkm->deskripsi }}</p>
          <a href="{{ route('umkm.detail', $umkm->id_umkm) }}"
            class="text-maroon-700 text-sm font-semibold hover:underline mt-3 self-end">
            Selengkapnya →
          </a>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Pagination Dots --}}
    @if ($umkms->lastPage() > 1)
    <div class="flex justify-center gap-2 mt-8">
      @for ($i = 1; $i <= $umkms->lastPage(); $i++)
        <a href="{{ $umkms->url($i) }}"
          class="w-2 h-2 rounded-full {{ $i == $umkms->currentPage() ? 'bg-maroon-700' : 'bg-gray-300 hover:bg-gray-400' }}"></a>
        @endfor
    </div>
    @endif
    @endif
  </div>
</section>
@endsection