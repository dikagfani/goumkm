@extends('layouts.auth')
@section('title','Buat Akun — UMKMGo')
@section('panel_title','Selamat Datang')

@section('content')
<div class="max-w-md w-full mx-auto">
  <h1 class="text-2xl font-bold mb-1">Buat akunmu</h1>
  <p class="text-gray-500 text-sm mb-6">Gratis! Lanjutkan dengan mengisi profil usaha.</p>

  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
      <input type="text" name="nama" required value="{{ old('nama') }}"
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none"
        placeholder="Masukkan Nama Lengkap">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">E-mail</label>
      <input type="email" name="email" required value="{{ old('email') }}"
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none"
        placeholder="Masukkan E-mail">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Kata Sandi</label>
      <input type="password" name="password" required
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none"
        placeholder="Masukkan Kata Sandi">
      <p class="text-xs text-gray-400 mt-1">Harus minimal 8 karakter</p>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label>
      <input type="password" name="password_confirmation" required
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none">
    </div>
    <label class="flex items-start gap-2 text-sm text-gray-600">
      <input type="checkbox" name="terms" value="1" class="mt-1 accent-maroon-700" required>
      <span>Dengan membuat akun, berarti Anda menyetujui <a href="#" class="font-bold">Syarat dan Ketentuan</a> serta <a href="#" class="font-bold">Kebijakan Privasi</a> kami.</span>
    </label>
    @if ($errors->any())<p class="text-red-600 text-sm">{{ $errors->first() }}</p>@endif
    <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Daftar</button>
  </form>
  <p class="text-center text-sm mt-6 text-gray-600">Sudah Punya Akun?
    <a href="{{ route('login') }}" class="font-bold text-maroon-700">Masuk</a>
  </p>
</div>
@endsection