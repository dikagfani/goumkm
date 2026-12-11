@extends('layouts.auth')
@section('title','Profil UMKM — UMKMGo')
@section('panel_title','Selamat Datang')

@section('content')
<div class="max-w-md w-full mx-auto">
  <h1 class="text-2xl font-bold mb-6">Profil UMKM</h1>
  <form method="POST" action="{{ route('umkm.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium mb-1">Nama Usaha</label>
      <input type="text" name="nama_umkm" required value="{{ old('nama_umkm') }}"
        class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none" placeholder="Masukkan Nama Usaha">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Kategori</label>
      <select name="id_kategori" required class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
        <option value="">Pilih Kategori</option>
        @foreach ($kategoris as $k)<option value="{{ $k->id_kategori }}" {{ old('id_kategori')==$k->id_kategori?'selected':'' }}>{{ $k->nama_kategori }}</option>@endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Deskripsi Usaha</label>
      <textarea name="deskripsi" rows="3" class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none" placeholder="Masukkan Deskripsi Usaha">{{ old('deskripsi') }}</textarea>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Alamat</label>
      <input type="text" name="alamat" value="{{ old('alamat') }}" class="w-full bg-gray-100 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none" placeholder="Masukkan Alamat">
    </div>
    <div class="grid grid-cols-2 gap-3">
      <div><label class="block text-sm font-medium mb-1">No. Whatsapp</label>
        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" class="w-full bg-gray-100 border rounded-lg px-3 py-3 focus:ring-2 focus:ring-maroon-500 outline-none" placeholder="ex: 08221234">
      </div>
      <div><label class="block text-sm font-medium mb-1">Instagram</label>
        <input type="text" name="instagram" value="{{ old('instagram') }}" class="w-full bg-gray-100 border rounded-lg px-3 py-3 focus:ring-2 focus:ring-maroon-500 outline-none" placeholder="ex: @absc_">
      </div>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Upload Gambar</label>
      <label class="flex items-center justify-center gap-2 bg-gray-100 border-2 border-dashed rounded-xl py-6 cursor-pointer text-gray-500 hover:border-maroon-400">
        <input type="file" name="foto" accept="image/*" class="hidden">
        📤 Klik untuk unggah (JPG/PNG, maks 2MB)
      </label>
    </div>
    @if ($errors->any())<p class="text-red-600 text-sm">{{ $errors->first() }}</p>@endif
    <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Lanjut</button>
  </form>
</div>
@endsection