@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' — UMKMGo')

@section('content')
@php
$wa = $umkm->no_whatsapp ? preg_replace('/[^0-9]/', '', $umkm->no_whatsapp) : null;
if ($wa && str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
@endphp

<div class="max-w-4xl mx-auto px-4 py-10">
  <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="h-64 bg-gray-200">
      @if ($umkm->fotoUmkms->isNotEmpty())
      <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4">
        @foreach ($umkm->fotoUmkms as $foto)
        <div class="aspect-square bg-gray-200 rounded-xl overflow-hidden border shadow-sm">
          <img src="{{ asset('uploads/foto/' . $foto->nama_file) }}"
            alt="{{ $foto->keterangan ?? $umkm->nama_umkm }}"
            class="w-full h-full object-cover hover:scale-105 transition duration-300">
        </div>
        @endforeach
      </div>
      @else
      <div class="h-64 bg-gray-200 rounded-xl flex items-center justify-center text-4xl mt-4">🏪</div>
      @endif

      <div class="p-6">
        <span class="text-xs bg-maroon-100 text-maroon-700 px-2 py-1 rounded-full">
          {{ $umkm->kategori->nama_kategori ?? 'Umum' }}
        </span>
        @php
        $isPremium = \App\Models\Langganan::where('id_umkm', $umkm->id_umkm)
        ->where('status_langganan', 'aktif')
        ->where('tanggal_berakhir', '>=', \Carbon\Carbon::today())
        ->exists();
        @endphp
        @if ($isPremium)
        <span class="inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-xs font-bold px-3 py-1 rounded-full">
          ⭐ UMKM PREMIUM
        </span>
        @endif
        <h1 class="text-3xl font-bold mt-3">{{ $umkm->nama_umkm }}</h1>
        <p class="text-gray-600 mt-3 whitespace-pre-line">{{ $umkm->deskripsi }}</p>

        <div class="mt-5 space-y-2 text-gray-700">
          @if ($umkm->alamat)
          <p>📍 {{ $umkm->alamat }}</p>
          @endif

          @if ($umkm->instagram)
          <p>
            📸
            <a href="https://instagram.com/{{ $umkm->instagram }}" target="_blank"
              class="text-maroon-700 hover:underline font-medium">
              {{ '@' . $umkm->instagram }}
            </a>
          </p>
          @endif

          @if ($umkm->no_whatsapp)
          <p>📱 {{ $umkm->no_whatsapp }}</p>
          @endif
        </div>
        {{-- INTEGRASI INT-06: tautan keluar WA --}}
        <div class="mt-8 flex gap-3">
          @if ($wa)
          <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Halo ' . $umkm->nama_umkm . ', saya menemukan usaha Anda di UMKMGo!') }}"
            target="_blank"
            class="bg-green-500 hover:bg-green-600 text-white px-5 py-2.5 rounded-lg font-medium">
            💬 Chat via WhatsApp
          </a>
          @endif
          <a href="{{ route('home') }}" class="border px-5 py-2.5 rounded-lg hover:bg-gray-100">← Kembali</a>
        </div>
      </div>
    </div>
  </div>
  @endsection