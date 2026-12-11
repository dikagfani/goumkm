@extends('layouts.app')

@section('title', 'Dashboard UMKM — UMKMGo')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-3xl font-bold">Dashboard UMKM</h1>
      <p class="text-gray-500 mt-1">Halo, {{ session('nama') }} 👋</p>
    </div>
    <a href="{{ route('umkm.edit') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
      ✏️ Edit Profil
    </a>
  </div>

  @if (!$umkm)
  <div class="bg-white rounded-2xl shadow-sm p-10 text-center">
    <p class="text-gray-500 mb-4">Anda belum mendaftarkan UMKM.</p>
    <a href="{{ route('umkm.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg">Daftar UMKM Sekarang</a>
  </div>
  @else
  {{-- STATUS VERIFIKASI --}}
  @php
  $statusColor = match($umkm->status_verifikasi) {
  'terverifikasi' => 'bg-green-100 text-green-700 border-green-300',
  'menunggu' => 'bg-yellow-100 text-yellow-700 border-yellow-300',
  'ditolak' => 'bg-red-100 text-red-700 border-red-300',
  };
  @endphp
  <div class="border rounded-xl px-4 py-3 mb-6 {{ $statusColor }}">
    <strong>Status Verifikasi:</strong>
    {{ ucfirst($umkm->status_verifikasi) }}
    @if ($umkm->status_verifikasi === 'menunggu')
    <span class="text-sm ml-2">— Admin sedang meninjau profil Anda.</span>
    @elseif ($umkm->status_verifikasi === 'ditolak')
    <span class="text-sm ml-2">— Silakan perbaiki profil dan kirim ulang.</span>
    @endif
  </div>

  {{-- KARTU PROFIL --}}
  <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
    <div class="h-40 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
    <div class="p-6 -mt-12">
      <div class="w-24 h-24 rounded-xl bg-white shadow-md overflow-hidden border-4 border-white">
        @if ($umkm->fotoUmkms->isNotEmpty())
        <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
          class="w-full h-full object-cover">
        @else
        <div class="w-full h-full flex items-center justify-center text-4xl bg-gray-100">🏪</div>
        @endif
      </div>
      <h2 class="text-2xl font-bold mt-3">{{ $umkm->nama_umkm }}</h2>
      <p class="text-sm text-indigo-600 font-medium">{{ $umkm->kategori->nama_kategori ?? 'Umum' }}</p>
      <p class="text-gray-600 mt-3 whitespace-pre-line">{{ $umkm->deskripsi }}</p>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5 text-sm">
        @if ($umkm->alamat) <div>📍 {{ $umkm->alamat }}</div> @endif
        @if ($umkm->no_whatsapp) <div>📱 {{ $umkm->no_whatsapp }}</div> @endif
        @if ($umkm->instagram) <div>📸 {{ '@' . $umkm->instagram }}</div> @endif
      </div>
    </div>
  </div>

  {{-- STATUS LANGGANAN PREMIUM --}}
  <div class="bg-white rounded-2xl shadow-sm p-6">
    <h3 class="font-bold text-lg mb-3">🌟 Status Langganan Premium</h3>

    @if ($langgananAktif)
    {{-- Sudah aktif --}}
    <div class="bg-gradient-to-r from-yellow-100 to-orange-100 rounded-xl p-4 border border-yellow-300">
      <p class="font-semibold text-orange-700">✅ Aktif — {{ $langgananAktif->paketLangganan->nama_paket }}</p>
      <p class="text-sm text-gray-600 mt-1">
        Berlaku: {{ \Carbon\Carbon::parse($langgananAktif->tanggal_mulai)->format('d M Y') }}
        s/d {{ \Carbon\Carbon::parse($langgananAktif->tanggal_berakhir)->format('d M Y') }}
      </p>
    </div>
    @else
    {{-- Belum berlangganan — tampilkan tombol --}}
    <div class="bg-gray-50 rounded-xl p-4">
      <p class="text-gray-600">Anda belum berlangganan paket premium.</p>
      <p class="text-sm text-gray-400 mt-1 mb-3">Upgrade untuk tampil di posisi paling atas katalog UMKMGo.</p>
      <a href="{{ route('umkm.langganan') }}"
        class="inline-block bg-maroon-700 hover:bg-maroon-800 text-white px-5 py-2.5 rounded-lg font-medium text-sm">
        ⭐ Langganan Sekarang
      </a>
    </div>
    @endif
  </div>

  @endif
</div>
@endsection