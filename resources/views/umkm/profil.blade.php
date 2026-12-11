@extends('layouts.umkm')
@section('title', 'Profil UMKM — UMKMGo')
@section('page_title', 'Profil UMKM')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
  <form method="POST" action="{{ route('umkm.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Foto Utama --}}
    <div class="relative w-48 h-48 bg-gray-200 rounded-xl overflow-hidden group">
      @if ($umkm->fotoUmkms->isNotEmpty())
      <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
        class="w-full h-full object-cover">
      @else
      <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Belum ada foto</div>
      @endif

      {{-- Overlay gelap saat hover --}}
      <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
        <label class="cursor-pointer flex flex-col items-center gap-1 text-white">
          <input type="file" name="foto" accept="image/*" class="hidden">
          {{-- Icon SVG kamera (bukan emoji) --}}
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <span class="text-xs font-medium">Ganti Foto</span>
        </label>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium mb-1">Nama Usaha</label>
        <input type="text" name="nama_umkm" required value="{{ old('nama_umkm', $umkm->nama_umkm) }}"
          class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Alamat</label>
        <input type="text" name="alamat" value="{{ old('alamat', $umkm->alamat) }}"
          class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="id_kategori" required class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
          @foreach ($kategoris as $k)
          <option value="{{ $k->id_kategori }}" {{ $umkm->id_kategori == $k->id_kategori ? 'selected' : '' }}>
            {{ $k->nama_kategori }}
          </option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">No. WhatsApp</label>
        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $umkm->no_whatsapp) }}"
          class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="4"
          class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Instagram</label>
        <input type="text" name="instagram" value="{{ old('instagram', $umkm->instagram) }}"
          class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
      </div>
    </div>

    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg p-3 text-sm">
      ⚠️ Menyimpan perubahan akan mereset status verifikasi ke <strong>"Menunggu"</strong>.
    </div>

    <div class="flex justify-center">
      <button class="bg-maroon-700 hover:bg-maroon-800 text-white px-8 py-3 rounded-full font-semibold">Simpan</button>
    </div>
  </form>
</div>
@endsection