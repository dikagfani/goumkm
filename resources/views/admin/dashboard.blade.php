@extends('layouts.admin')
@section('title', 'Dashboard Admin — UMKMGo')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
  {{-- Total UMKM --}}
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-maroon-700">
    <p class="text-sm text-gray-500 mb-2">Total UMKM</p>
    <p class="text-3xl font-bold text-maroon-800">{{ $stats['total_umkm'] }}</p>
  </div>

  {{-- Menunggu Verifikasi --}}
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-400">
    <p class="text-sm text-gray-500 mb-2">Menunggu Verifikasi</p>
    <p class="text-3xl font-bold text-yellow-600">{{ $stats['umkm_menunggu'] }}</p>
  </div>

  {{-- Bayar Pending --}}
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-400">
    <p class="text-sm text-gray-500 mb-2">Bayar Pending</p>
    <p class="text-3xl font-bold text-orange-600">{{ $stats['bayar_menunggu'] }}</p>
  </div>

  {{-- Paket Aktif --}}
  <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
    <p class="text-sm text-gray-500 mb-2">Paket Aktif</p>
    <p class="text-3xl font-bold text-green-600">{{ $stats['langganan_aktif'] }}</p>
  </div>
</div>
@endsection