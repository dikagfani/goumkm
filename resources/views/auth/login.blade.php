@extends('layouts.app')

@section('title', 'Masuk — UMKMGo')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
  <div class="bg-white rounded-2xl shadow-sm p-8">
    <h1 class="text-2xl font-bold text-center mb-6">Masuk ke Akun</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" required
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none"
          value="{{ old('email') }}">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" name="password" required
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
      </div>
      @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
      <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-medium">Masuk</button>
    </form>
    <p class="text-center text-sm mt-4">Belum punya akun?
      <a href="{{ route('register') }}" class="text-indigo-600 font-medium">Daftar UMKM</a>
    </p>
  </div>
</div>
@endsection