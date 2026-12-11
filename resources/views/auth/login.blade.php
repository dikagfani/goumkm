@extends('layouts.auth')
@section('title','Masuk — UMKMGo')
@section('panel_title','Selamat Datang!')

@section('content')
<div class="max-w-md w-full mx-auto">
  <h1 class="text-2xl font-bold mb-1">Masuk</h1>
  <p class="text-gray-500 text-sm mb-6">Lanjutkan mengelola usaha Anda di UMKMGo.</p>

  <form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium mb-1">E-mail</label>
      <input type="email" name="email" required value="{{ old('email') }}"
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none"
        placeholder="Masukkan Email">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Kata sandi</label>
      <input type="password" name="password" required
        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-maroon-500 outline-none"
        placeholder="Masukkan Kata sandi">
      <div class="text-right mt-1">
        {{-- Di luar ERD & batasan masalah (no transaksi/reset) → nonaktif untuk demo --}}
        <span class="text-xs text-gray-400 cursor-not-allowed">Lupa Kata Sandi?</span>
      </div>
    </div>
    @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    @if (session('error'))<p class="text-red-600 text-sm">{{ session('error') }}</p>@endif
    <button class="w-full bg-maroon-700 hover:bg-maroon-800 text-white py-3 rounded-full font-semibold">Masuk</button>
  </form>
  <p class="text-center text-sm mt-6 text-gray-600">Tidak Punya Akun?
    <a href="{{ route('register') }}" class="font-bold text-maroon-700">Daftar</a>
  </p>
</div>
@endsection