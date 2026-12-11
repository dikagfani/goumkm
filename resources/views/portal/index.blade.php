@extends('layouts.app')

@section('title', 'Beranda — UMKMGo')

@section('content')
{{-- HERO --}}
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16 text-center px-4">
  <h1 class="text-4xl font-bold mb-3">Temukan UMKM Terbaik 🇮🇩</h1>
  <p class="text-indigo-100 max-w-xl mx-auto">
    Katalog terkurasi & terverifikasi. Jelajahi usaha lokal, lalu pesan layanan digitalisasi untuk usaha Anda.
  </p>
</section>

<div class="max-w-7xl mx-auto px-4 py-10">

  {{-- FILTER KATEGORI --}}
  <div class="flex flex-wrap gap-2 mb-8">
    <a href="{{ route('home') }}"
      class="px-4 py-2 rounded-full text-sm {{ !request('kategori') ? 'bg-indigo-600 text-white' : 'bg-white border' }}">Semua</a>
    @foreach ($kategoris as $k)
    <a href="{{ route('home', ['kategori' => $k->id_kategori]) }}"
      class="px-4 py-2 rounded-full text-sm {{ request('kategori') == $k->id_kategori ? 'bg-indigo-600 text-white' : 'bg-white border hover:border-indigo-400' }}">
      {{ $k->nama_kategori }}
    </a>
    @endforeach
  </div>

  {{-- GRID UMKM --}}
  @if ($umkms->isEmpty())
  <p class="text-center text-gray-400 py-16">Belum ada UMKM terverifikasi. Silakan cek kembali nanti.</p>
  @else
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach ($umkms as $umkm)
    <a href="{{ route('umkm.detail', $umkm->id_umkm) }}"
      class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition overflow-hidden block">
      <div class="h-40 bg-gray-200 overflow-hidden">
        @if ($umkm->fotoUmkms->isNotEmpty())
        <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
          alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
        @else
        <div class="w-full h-full flex items-center justify-center text-4xl">🏪</div>
        @endif
      </div>
      <div class="p-4">
        <span class="text-xs bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full">
          {{ $umkm->kategori->nama_kategori ?? 'Umum' }}
        </span>
        @if ($umkm->is_premium ?? false)
        <span class="inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full mt-2">
          ⭐ PREMIUM
        </span>
        @endif
        @if ($umkm->is_premium ?? false)
        <span class="inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full mt-2 shadow-sm">
          ⭐ PREMIUM
        </span>
        @endif
        <h3 class="font-bold mt-2 truncate">{{ $umkm->nama_umkm }}</h3>
        <p class="text-sm text-gray-500 line-clamp-2 mt-1">{{ $umkm->deskripsi }}</p>
      </div>
    </a>
    @endforeach
  </div>

  <div class="mt-10 flex justify-center">
    {{ $umkms->appends(request()->query())->links() }}
  </div>
  @endif
</div>
@endsection