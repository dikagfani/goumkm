@extends('layouts.app')

@section('title', 'Daftar UMKM — UMKMGo')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold mb-2">Daftarkan UMKM Anda</h1>
  <p class="text-gray-500 mb-6">Lengkapi data di bawah ini. Admin akan meninjau sebelum profil Anda tampil di publik.</p>

  <form method="POST" action="{{ route('umkm.store') }}" enctype="multipart/form-data"
    class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
    @csrf

    <div>
      <label class="block text-sm font-medium mb-1">Nama Usaha <span class="text-red-500">*</span></label>
      <input type="text" name="nama_umkm" required value="{{ old('nama_umkm') }}"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Kategori <span class="text-red-500">*</span></label>
      <select name="id_kategori" required
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategoris as $k)
        <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
          {{ $k->nama_kategori }}
        </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Deskripsi Usaha</label>
      <textarea name="deskripsi" rows="4"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('deskripsi') }}</textarea>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Alamat</label>
      <textarea name="alamat" rows="2"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('alamat') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">No. WhatsApp</label>
        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
          placeholder="08xxxxxxxxxx"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Akun Instagram</label>
        <input type="text" name="instagram" value="{{ old('instagram') }}"
          placeholder="username_tanpa_@"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Foto Usaha (opsional)</label>
      <input type="file" name="foto" accept="image/*"
        class="w-full border rounded-lg px-3 py-2 text-sm">
      <p class="text-xs text-gray-400 mt-1">Format: JPG/PNG, maks 2MB</p>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 text-sm">
      {{ $errors->first() }}
    </div>
    @endif

    <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-medium">
      Kirim untuk Diverifikasi
    </button>
  </form>
</div>
@endsection