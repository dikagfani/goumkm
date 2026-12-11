@extends('layouts.app')
@section('title', 'Dashboard Admin — UMKMGo')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-3xl font-bold text-maroon-800">Dashboard Admin</h1>
      <p class="text-gray-500 mt-1">Selamat datang, {{ session('nama') }} 👋</p>
    </div>
    <a href="{{ route('admin.verifikasi.umkm') }}"
      class="bg-maroon-700 hover:bg-maroon-800 text-white px-5 py-2.5 rounded-lg font-medium">
      📋 Verifikasi UMKM
    </a>
  </div>

  {{-- STATISTIK UMKM (4 kartu) --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-maroon-700">
      <p class="text-sm text-gray-500">Total UMKM</p>
      <p class="text-3xl font-bold mt-1 text-maroon-800">{{ $stats['total_umkm'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-yellow-400">
      <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
      <p class="text-3xl font-bold mt-1 text-yellow-600">{{ $stats['umkm_menunggu'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-green-500">
      <p class="text-sm text-gray-500">UMKM Terverifikasi</p>
      <p class="text-3xl font-bold mt-1 text-green-600">{{ $stats['umkm_terverifikasi'] }}</p>
    </div>
    {{-- ⬅️ KARTU BARU: UMKM DITOLAK --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-red-500">
      <p class="text-sm text-gray-500">UMKM Ditolak</p>
      <p class="text-3xl font-bold mt-1 text-red-600">{{ $stats['umkm_ditolak'] }}</p>
    </div>
  </div>

  {{-- STATISTIK PEMBAYARAN --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-10">
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-orange-400">
      <p class="text-sm text-gray-500">Pembayaran Menunggu</p>
      <p class="text-3xl font-bold mt-1 text-orange-600">{{ $stats['bayar_menunggu'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-indigo-400">
      <p class="text-sm text-gray-500">Total Kategori</p>
      <p class="text-3xl font-bold mt-1 text-indigo-600">{{ $stats['total_kategori'] }}</p>
    </div>
  </div>

  {{-- MENU CEPAT --}}
  <h2 class="text-xl font-bold mb-4 text-maroon-800">Menu Cepat</h2>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="{{ route('admin.verifikasi.umkm') }}"
      class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition block">
      <div class="text-3xl mb-2">🏪</div>
      <h3 class="font-bold">Verifikasi UMKM</h3>
      <p class="text-sm text-gray-500 mt-1">Approve/reject pendaftaran UMKM baru</p>
    </a>
    <a href="{{ route('admin.verifikasi.pembayaran') }}"
      class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition block {{ $stats['bayar_menunggu']>0?'border-2 border-orange-300':'' }}">
      <div class="text-3xl mb-2">💳</div>
      <h3 class="font-bold">Verifikasi Pembayaran</h3>
      <p class="text-sm text-gray-500 mt-1">{{ $stats['bayar_menunggu'] }} pembayaran menunggu konfirmasi</p>
    </a>
    <div class="bg-white rounded-2xl shadow-sm p-6 opacity-60 cursor-not-allowed">
      <div class="text-3xl mb-2">📦</div>
      <h3 class="font-bold">Kelola Paket</h3>
      <p class="text-sm text-gray-500 mt-1">CRUD paket langganan (segera hadir)</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 opacity-60 cursor-not-allowed">
      <div class="text-3xl mb-2">🏷️</div>
      <h3 class="font-bold">Kelola Kategori</h3>
      <p class="text-sm text-gray-500 mt-1">CRUD kategori usaha (segera hadir)</p>
    </div>
  </div>
</div>
@endsection