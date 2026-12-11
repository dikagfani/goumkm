@extends('layouts.auth')
@section('title','Pilih Langganan — UMKMGo')
@section('panel_title','Pilih Langganan')

@section('content')
<div class="max-w-md w-full mx-auto">
  <h1 class="text-2xl font-bold mb-1">Pilih Langganan</h1>
  <p class="text-gray-500 text-sm mb-6">Tampil di posisi teratas katalog. Bisa dilewati dan diaktifkan kapan saja dari dashboard.</p>

  <form method="POST" action="{{ route('umkm.langganan.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @foreach ($paket as $p)
    <label class="flex items-center gap-3 border rounded-xl p-4 cursor-pointer hover:border-maroon-500 {{ $loop->first?'border-maroon-500 bg-maroon-50':'border-gray-200' }}">
      <input type="radio" name="id_paket" value="{{ $p->id_paket }}" {{ $loop->first?'checked':'' }} class="accent-maroon-700">
      <div class="flex-1">
        <div class="font-bold">{{ $p->nama_paket }}</div>
        <div class="text-xs text-gray-500">Berlaku {{ $p->durasi }} bulan</div>
      </div>
      <div class="font-bold text-gold-600">Rp{{ number_format($p->harga,0,',','.') }}</div>
    </label>
    @endforeach

    <div>
      <label class="block text-sm font-medium mb-1">Unggah Bukti Transfer</label>
      <label class="flex items-center justify-center gap-2 bg-gray-100 border-2 border-dashed rounded-xl py-5 cursor-pointer text-gray-500">
        <input type="file" name="bukti" accept="image/*,.pdf" class="hidden">
        📤 Bukti pembayaran (JPG/PNG/PDF)
      </label>
    </div>
    @if ($errors->any())<p class="text-red-600 text-sm">{{ $errors->first() }}</p>@endif

    <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Langganan Sekarang</button>
  </form>
  <a href="{{ route('umkm.langganan.skip') }}" class="block text-center text-sm text-gray-500 underline mt-3">Lewati untuk sekarang</a>
</div>
@endsection