@extends('layouts.app')

@section('title', 'Edit Profil — UMKMGo')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Edit Profil UMKM</h1>
    <a href="{{ route('umkm.dashboard') }}" class="text-indigo-600 hover:underline text-sm">← Kembali</a>
  </div>

  <form method="POST" action="{{ route('umkm.update') }}" enctype="multipart/form-data"
    class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-sm font-medium mb-1">Nama Usaha <span class="text-red-500">*</span></label>
      <input type="text" name="nama_umkm" required value="{{ old('nama_umkm', $umkm->nama_umkm) }}"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Kategori <span class="text-red-500">*</span></label>
      <select name="id_kategori" required
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        @foreach ($kategoris as $k)
        <option value="{{ $k->id_kategori }}" {{ $umkm->id_kategori == $k->id_kategori ? 'selected' : '' }}>
          {{ $k->nama_kategori }}
        </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Deskripsi Usaha</label>
      <textarea name="deskripsi" rows="4"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Alamat</label>
      <textarea name="alamat" rows="2"
        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('alamat', $umkm->alamat) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">No. WhatsApp</label>
        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $umkm->no_whatsapp) }}"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Akun Instagram</label>
        <input type="text" name="instagram" value="{{ old('instagram', $umkm->instagram) }}"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Tambah Foto Baru (opsional)</label>
      <input type="file" name="foto" accept="image/*"
        class="w-full border rounded-lg px-3 py-2 text-sm">
    </div>

    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg p-3 text-sm">
      ⚠️ Menyimpan perubahan akan mereset status verifikasi ke <strong>"Menunggu"</strong> dan perlu di-approve ulang oleh admin.
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 text-sm">
      {{ $errors->first() }}
    </div>
    @endif

    <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-medium">
      Simpan Perubahan
    </button>
  </form>
</div>
@endsection