@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran — Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold">Verifikasi Pembayaran</h1>
      <p class="text-gray-500 text-sm mt-1">{{ $pembayarans->count() }} pembayaran menunggu verifikasi.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="text-maroon-700 hover:underline text-sm">← Dashboard</a>
  </div>

  @if ($pembayarans->isEmpty())
  <div class="bg-white rounded-2xl shadow-sm p-12 text-center text-gray-400">
    <div class="text-5xl mb-3">🎉</div>
    <p>Tidak ada pembayaran yang menunggu.</p>
  </div>
  @else
  <div class="space-y-4">
    @foreach ($pembayarans as $p)
    @php $lang = $p->langganan; $umkm = $lang->umkm; $paket = $lang->paketLangganan; @endphp
    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col sm:flex-row gap-5">
      {{-- Bukti Transfer --}}
      <div class="w-full sm:w-56 flex-shrink-0">
        <p class="text-xs text-gray-500 mb-1">Bukti Transfer</p>
        @php $ext = strtolower(pathinfo($p->bukti_pembayaran, PATHINFO_EXTENSION)); @endphp
        @if (in_array($ext, ['jpg','jpeg','png','gif']))
        <a href="{{ route('admin.lihat.bukti', $p->bukti_pembayaran) }}" target="_blank">
          <img src="{{ route('admin.lihat.bukti', $p->bukti_pembayaran) }}" class="w-full rounded-xl border hover:shadow-md transition">
        </a>
        @else
        <a href="{{ route('admin.lihat.bukti', $p->bukti_pembayaran) }}" target="_blank"
          class="block bg-gray-100 rounded-xl p-6 text-center text-sm">📄 Lihat PDF</a>
        @endif
      </div>

      {{-- Detail --}}
      <div class="flex-1">
        <h3 class="font-bold text-lg">{{ $umkm->nama_umkm ?? '-' }}</h3>
        <p class="text-sm text-gray-500">Pemilik: {{ $umkm->user->nama ?? '-' }}</p>
        <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
          <div><span class="text-gray-500">Paket:</span> <strong>{{ $paket->nama_paket }}</strong></div>
          <div><span class="text-gray-500">Nominal:</span> <strong class="text-maroon-700">Rp{{ number_format($p->jumlah_pembayaran,0,',','.') }}</strong></div>
          <div><span class="text-gray-500">Tanggal Bayar:</span> {{ \Carbon\Carbon::parse($p->tanggal_pembayaran)->format('d M Y') }}</div>
          <div><span class="text-gray-500">Durasi:</span> {{ $paket->durasi }} bulan</div>
        </div>
      </div>

      {{-- Aksi --}}
      <div class="flex sm:flex-col gap-2 flex-shrink-0">
        <form method="POST" action="{{ route('admin.approve.pembayaran', $p->id_pembayaran) }}"
          onsubmit="return confirm('Setujui pembayaran ini? Langganan akan otomatis aktif.')">
          @csrf
          <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium">✅ Approve</button>
        </form>
        <form method="POST" action="{{ route('admin.reject.pembayaran', $p->id_pembayaran) }}"
          onsubmit="return confirm('Tolak pembayaran ini?')">
          @csrf
          <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">❌ Reject</button>
        </form>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>
@endsection