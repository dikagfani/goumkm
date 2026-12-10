@extends('layouts.app')

@section('title', 'Daftar — UMKMGo')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
  <div class="bg-white rounded-2xl shadow-sm p-8">
    <h1 class="text-2xl font-bold text-center mb-2">Daftar Akun UMKM</h1>
    <p class="text-center text-sm text-gray-500 mb-6">Gratis! Setelah daftar, lengkapi profil usaha Anda.</p>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input type="text" name="nama" required value="{{ old('nama') }}"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" required value="{{ old('email') }}"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" name="password" required
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      @if ($errors->any())
      <p class="text-red-500 text-sm">{{ $errors->first() }}</p>
      @endif
      <button class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-lg font-medium">Daftar</button>
    </form>
    <p class="text-center text-sm mt-4">Sudah punya akun?
      <a href="{{ route('login') }}" class="text-indigo-600 font-medium">Masuk</a>
    </p>
  </div>
</div>
@endsection