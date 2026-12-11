@extends('layouts.umkm')
@section('title', 'Langganan — UMKMGo')
@section('page_title', 'Langganan')

@section('content')
@if ($langgananAktif)
{{-- SUDAH LANGGANAN AKTIF — tampilkan perpanjang --}}
<div class="bg-green-50 border border-green-300 rounded-xl p-4 mb-6">
  <p class="text-green-700 font-medium">✅ Langganan Anda aktif: <strong>{{ $langgananAktif->paketLangganan->nama_paket }}</strong></p>
  <p class="text-sm text-green-600">Berlaku s/d {{ \Carbon\Carbon::parse($langgananAktif->tanggal_berakhir)->format('d M Y') }}</p>
</div>

<h2 class="text-lg font-bold mb-4 text-maroon-800">Perpanjang Langganan</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
  @foreach ($paket as $p)
  <label class="border-2 rounded-xl p-4 cursor-pointer hover:border-maroon-500 transition {{ $loop->first ? 'border-maroon-500 bg-maroon-50' : 'border-gray-200' }}">
    <input type="radio" name="id_paket" value="{{ $p->id_paket }}" class="hidden paket-radio" {{ $loop->first ? 'checked' : '' }}>
    <div class="font-bold">{{ $p->nama_paket }}</div>
    <div class="text-sm text-gray-500">Durasi: {{ $p->durasi }} bulan</div>
    <div class="font-bold text-gold-600 mt-2">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
  </label>
  @endforeach
</div>

@if ($pembayaranPending)
<div class="bg-yellow-50 border border-yellow-300 rounded-xl p-4 mb-6">
  <p class="text-yellow-700 font-medium">⏳ Anda sudah memiliki pembayaran yang menunggu verifikasi admin.</p>
  <p class="text-sm text-yellow-600">Silakan tunggu atau hubungi admin jika ada kendala.</p>
</div>
@else
{{-- QR + Upload Bukti --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold mb-3">QR Code Pembayaran</h3>
    {{-- Placeholder QR — ganti dengan QRIS asli saat produksi --}}
    <div class="bg-gray-100 rounded-lg p-8 text-center">
      <div class="text-6xl mb-2">📱</div>
      <p class="text-sm text-gray-600">Scan QR untuk transfer</p>
      <p class="text-xs text-gray-400 mt-2">Atau transfer ke:</p>
      <p class="font-bold text-maroon-700">BCA 1234567890</p>
      <p class="text-sm">a.n. UMKMGo</p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold mb-3">Upload Bukti Transfer</h3>
    <form method="POST" action="{{ route('umkm.langganan.store') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <input type="hidden" name="id_paket" id="selectedPaket" value="{{ $paket->first()->id_paket }}">
      <label class="flex items-center justify-center gap-2 bg-gray-100 border-2 border-dashed rounded-xl py-8 cursor-pointer text-gray-500 hover:border-maroon-400">
        <input type="file" name="bukti" accept="image/*,application/pdf" required class="hidden">
        <span class="text-2xl">📤</span>
        <span>Unggah bukti transfer</span>
      </label>
      <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Kirim Bukti</button>
    </form>
  </div>
</div>
@endif

@else
{{-- BELUM LANGGANAN — tawarkan langganan --}}
<div class="bg-gradient-to-r from-gold-300/20 to-gold-400/20 border border-gold-400 rounded-xl p-6 mb-6">
  <h2 class="text-xl font-bold text-gold-600 mb-2">⭐ Upgrade ke Premium</h2>
  <p class="text-gray-700">Tampil di posisi paling atas katalog UMKMGo dan dapatkan visibilitas lebih tinggi.</p>
</div>

<h2 class="text-lg font-bold mb-4 text-maroon-800">Pilih Paket Langganan</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
  @foreach ($paket as $p)
  <label class="border-2 rounded-xl p-4 cursor-pointer hover:border-maroon-500 transition {{ $loop->first ? 'border-maroon-500 bg-maroon-50' : 'border-gray-200' }}">
    <input type="radio" name="id_paket" value="{{ $p->id_paket }}" class="hidden paket-radio" {{ $loop->first ? 'checked' : '' }}>
    <div class="font-bold">{{ $p->nama_paket }}</div>
    <div class="text-sm text-gray-500">Durasi: {{ $p->durasi }} bulan</div>
    <div class="font-bold text-gold-600 mt-2">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
  </label>
  @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold mb-3">QR Code Pembayaran</h3>
    <div class="bg-gray-100 rounded-lg p-8 text-center">
      <div class="text-6xl mb-2">📱</div>
      <p class="text-sm text-gray-600">Scan QR untuk transfer</p>
      <p class="text-xs text-gray-400 mt-2">Atau transfer ke:</p>
      <p class="font-bold text-maroon-700">BCA 1234567890</p>
      <p class="text-sm">a.n. UMKMGo</p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold mb-3">Upload Bukti Transfer</h3>
    <form method="POST" action="{{ route('umkm.langganan.store') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <input type="hidden" name="id_paket" id="selectedPaket" value="{{ $paket->first()->id_paket }}">
      <label class="flex items-center justify-center gap-2 bg-gray-100 border-2 border-dashed rounded-xl py-8 cursor-pointer text-gray-500 hover:border-maroon-400">
        <input type="file" name="bukti" accept="image/*,application/pdf" required class="hidden">
        <span class="text-2xl">📤</span>
        <span>Unggah bukti transfer</span>
      </label>
      <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Kirim Bukti</button>
    </form>
  </div>
</div>
@endif

<script>
  document.querySelectorAll('.paket-radio').forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('.paket-radio').forEach(r => {
        r.closest('label').classList.remove('border-maroon-500', 'bg-maroon-50');
        r.closest('label').classList.add('border-gray-200');
      });
      radio.closest('label').classList.add('border-maroon-500', 'bg-maroon-50');
      radio.closest('label').classList.remove('border-gray-200');
      document.getElementById('selectedPaket').value = radio.value;
    });
  });
</script>
@endsection