@extends('layouts.app')

@section('title', 'Verifikasi UMKM — Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold">Verifikasi UMKM</h1>
      <p class="text-gray-500 text-sm mt-1">
        {{ $umkms->count() }} UMKM menunggu verifikasi Anda.
      </p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:underline text-sm">← Kembali ke Dashboard</a>
  </div>

  @if ($umkms->isEmpty())
  <div class="bg-white rounded-2xl shadow-sm p-12 text-center text-gray-400">
    <div class="text-5xl mb-3">🎉</div>
    <p>Tidak ada UMKM yang menunggu verifikasi.</p>
  </div>
  @else
  <div class="space-y-4">
    @foreach ($umkms as $umkm)
    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col sm:flex-row sm:items-center gap-4">
      {{-- Foto / Placeholder --}}
      <div class="w-20 h-20 rounded-xl bg-gray-200 overflow-hidden flex-shrink-0">
        @if ($umkm->fotoUmkms->isNotEmpty())
        <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
          class="w-full h-full object-cover">
        @else
        <div class="w-full h-full flex items-center justify-center text-3xl">🏪</div>
        @endif
      </div>

      {{-- Info UMKM --}}
      <div class="flex-1 min-w-0">
        <h3 class="font-bold text-lg truncate">{{ $umkm->nama_umkm }}</h3>
        <p class="text-sm text-gray-500">
          <span class="bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full text-xs">
            {{ $umkm->kategori->nama_kategori ?? 'Umum' }}
          </span>
          · Diajukan oleh {{ $umkm->user->nama ?? '-' }}
        </p>
        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $umkm->deskripsi }}</p>
        <div class="text-xs text-gray-400 mt-2 space-x-3">
          @if ($umkm->no_whatsapp) <span>📱 {{ $umkm->no_whatsapp }}</span> @endif
          @if ($umkm->instagram) <span>📸 @{{ $umkm->instagram }}</span> @endif
        </div>
      </div>

      {{-- Aksi --}}
      <div class="flex gap-2 flex-shrink-0">
        <form method="POST" action="{{ route('admin.approve.umkm', $umkm->id_umkm) }}"
          onsubmit="return confirm('Setujui UMKM ini?')">
          @csrf
          <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ✅ Approve
          </button>
        </form>
        <form method="POST" action="{{ route('admin.reject.umkm', $umkm->id_umkm) }}"
          onsubmit="return confirm('Tolak UMKM ini?')">
          @csrf
          <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ❌ Reject
          </button>
        </form>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>
@endsection