@extends('layouts.umkm')
@section('title', 'Profil UMKM — UMKMGo')
@section('page_title', 'Profil UMKM')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
  <form method="POST" action="{{ route('umkm.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Foto Utama --}}
    <div class="relative w-40 h-40 bg-gray-200 rounded-xl overflow-hidden">
      @if ($umkm->fotoUmkms->isNotEmpty())
      <img src="{{ asset('uploads/foto/' . $umkm->fotoUmkms->first()->nama_file) }}"
        class="w-full h-full object-cover">
      @endif
      <label class="absolute bottom-2 right-2 bg-white rounded-full p-2 shadow cursor-pointer hover:bg-gray-100">
        <input type="file" name="foto" accept="image/*" class="hidden">
        <span class="text-lg">📷</span>
      </label>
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