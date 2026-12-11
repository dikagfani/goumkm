@extends('layouts.umkm')
@section('title', 'Galeri Foto — UMKMGo')
@section('page_title', 'Galeri Foto')

@section('content')
{{-- UPLOAD AREA --}}
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
  <form method="POST" action="{{ route('umkm.galeri.upload') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium mb-1">Keterangan (opsional)</label>
      <input type="text" name="keterangan" placeholder="Contoh: Foto produk terbaru"
        class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
    </div>
    <div>
      <label class="flex items-center justify-center gap-2 bg-gray-100 border-2 border-dashed rounded-xl py-10 cursor-pointer text-gray-500 hover:border-maroon-400 transition">
        <input type="file" name="foto" accept="image/*" required class="hidden">
        <span class="text-3xl">📤</span>
        <span>Klik untuk unggah foto (JPG/PNG, maks 2MB)</span>
      </label>
    </div>
    <div class="flex justify-end">
      <button class="bg-maroon-700 hover:bg-maroon-800 text-white px-6 py-2 rounded-full font-medium">Unggah</button>
    </div>
  </form>
</div>

{{-- GRID FOTO --}}
@if ($fotoList->isEmpty())
<div class="bg-white rounded-xl shadow-sm p-12 text-center text-gray-400">
  <p>Belum ada foto di galeri. Unggah foto pertama Anda di atas.</p>
</div>
@else
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
  @foreach ($fotoList as $foto)
  <div class="bg-white rounded-xl shadow-sm overflow-hidden group">
    <div class="aspect-square bg-gray-200">
      <img src="{{ asset('uploads/foto/' . $foto->nama_file) }}"
        class="w-full h-full object-cover">
    </div>
    @if ($foto->keterangan)
    <p class="text-xs text-gray-500 px-3 py-2 truncate">{{ $foto->keterangan }}</p>
    @endif
    <form method="POST" action="{{ route('umkm.galeri.hapus', $foto->id_foto) }}"
      onsubmit="return confirm('Hapus foto ini?')">
      @csrf
      @method('DELETE')
      <button class="w-full bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2 font-medium">Hapus</button>
    </form>
  </div>
  @endforeach
</div>
@endif
@endsection