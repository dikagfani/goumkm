@extends('layouts.umkm')
@section('title', 'Ringkasan — UMKMGo')
@section('page_title', 'Ringkasan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
  {{-- STATUS VERIFIKASI --}}
  @php
  $badgeColor = match($umkm->status_verifikasi) {
  'terverifikasi' => 'bg-green-100 text-green-700 border-green-300',
  'menunggu' => 'bg-yellow-100 text-yellow-700 border-yellow-300',
  'ditolak' => 'bg-red-100 text-red-700 border-red-300',
  };
  @endphp
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-maroon-700">
    <h3 class="text-lg font-bold text-gray-800 mb-2">Status Verifikasi</h3>
    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium border {{ $badgeColor }}">
      {{ ucfirst($umkm->status_verifikasi) }}
    </span>
    @if ($umkm->status_verifikasi === 'menunggu')
    <p class="text-sm text-gray-500 mt-3">Admin sedang meninjau profil Anda.</p>
    @elseif ($umkm->status_verifikasi === 'ditolak')
    <p class="text-sm text-gray-500 mt-3">Silakan perbaiki profil di menu Profil UMKM.</p>
    @endif
  </div>

  {{-- STATUS LANGGANAN --}}
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-gold-500">
    <h3 class="text-lg font-bold text-gray-800 mb-2">Status Langganan</h3>
    @if ($langgananAktif)
    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700 border border-green-300">
      ✅ Aktif
    </span>
    <p class="text-sm text-gray-600 mt-3">
      <strong>{{ $langgananAktif->paketLangganan->nama_paket }}</strong><br>
      Berlaku s/d {{ \Carbon\Carbon::parse($langgananAktif->tanggal_berakhir)->format('d M Y') }}
    </p>
    @else
    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-600 border border-gray-300">
      Belum Langganan
    </span>
    <p class="text-sm text-gray-500 mt-3">Upgrade untuk tampil di posisi paling atas katalog.</p>
    @endif
  </div>
</div>

{{-- BANNER LAYANAN --}}
<div class="bg-gradient-to-r from-maroon-700 to-maroon-900 rounded-xl p-8 text-white">
  <div class="flex items-center justify-between flex-wrap gap-4">
    <div class="flex-1 min-w-[300px]">
      <h2 class="text-2xl font-bold mb-2">Layanan Digitalisasi UMKMGo</h2>
      <p class="text-maroon-100 mb-1">Jasa edit logo, pembuatan katalog digital, konsultasi branding, dan lainnya.</p>
      <p class="text-maroon-100">Konsultasikan kebutuhan usaha Anda langsung via WhatsApp.</p>
    </div>
    <a href="{{ route('layanan') }}" target="_blank"
      class="bg-white text-maroon-700 px-6 py-3 rounded-full font-bold hover:bg-maroon-50 transition">
      Lihat Layanan →
    </a>
  </div>
</div>
@endsection