@extends('layouts.app')

@section('title', 'Layanan — UMKMGo')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-bold text-center">Layanan Digitalisasi UMKMGo</h1>
  <p class="text-center text-gray-500 mt-2 mb-10">Konsultasikan kebutuhan usaha Anda langsung via WhatsApp.</p>

  <div class="grid sm:grid-cols-2 gap-6">
    @foreach (config('umkmgo.deskripsi_layanan') as $l)
    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
      <div class="text-4xl mb-3">{{ $l['emoji'] }}</div>
      <h3 class="font-bold text-lg">{{ $l['nama'] }}</h3>
      <p class="text-gray-500 text-sm mt-1 flex-1">{{ $l['deskripsi'] }}</p>
      <p class="font-semibold text-indigo-600 mt-3">{{ $l['estimasi'] }}</p>

      @if ($isUMKM)
      {{-- UMKM terverifikasi: boleh langsung konsultasi --}}
      <a href="https://wa.me/{{ config('umkmgo.wa_konsultasi') }}?text={{ urlencode('Halo Admin UMKMGo, saya ingin memesan layanan: ' . $l['nama']) }}"
        target="_blank"
        class="mt-4 bg-green-500 hover:bg-green-600 text-white text-center py-2.5 rounded-lg font-medium">
        💬 Pesan / Konsultasi via WA
      </a>
      @else
      {{-- Pengunjung biasa: dikunci, arahkan daftar --}}
      <div class="mt-4">
        <a href="{{ route('register') }}"
          class="block bg-gray-200 text-gray-600 text-center py-2.5 rounded-lg font-medium cursor-pointer hover:bg-gray-300">
          🔒 Daftar UMKM untuk Memesan
        </a>
        <p class="text-xs text-gray-400 mt-1 text-center">Pemesanan layanan khusus untuk UMKM terdaftar.</p>
      </div>
      @endif
    </div>
    @endforeach
  </div>
</div>
@endsection