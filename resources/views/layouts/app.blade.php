<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', config('umkmgo.nama_aplikasi'))</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            maroon: {
              50: '#FBF0F1',
              100: '#F6DDE0',
              200: '#EAB9BF',
              300: '#DB8C95',
              400: '#C55C69',
              500: '#A83A49',
              600: '#8B2635',
              700: '#6E1423',
              800: '#540F1A',
              900: '#3D0A12'
            },
            gold: {
              300: '#E3C77A',
              400: '#D4AF37',
              500: '#C89B3C',
              600: '#A67C22'
            }
          }
        }
      }
    }
  </script>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

  {{-- NAVBAR --}}
  <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="{{ route('home') }}" class="flex items-center">
        <img src="{{ asset('images/logo.png') }}" alt="UMKMGo Logo" class="h-10 w-auto">
      </a>

      <div class="flex items-center gap-6 text-sm font-medium">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-maroon-700 font-bold' : 'text-gray-600 hover:text-maroon-700' }}">Beranda</a>
        <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'text-maroon-700 font-bold' : 'text-gray-600 hover:text-maroon-700' }}">UMKM</a>
        <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'text-maroon-700 font-bold' : 'text-gray-600 hover:text-maroon-700' }}">Layanan</a>
      </div>

      <div class="flex items-center gap-3">
        @if (session('user_id'))
        <span class="text-sm text-gray-600 hidden sm:inline">Halo, {{ session('nama') }}</span>
        @if (session('role') === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="bg-maroon-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-maroon-800 transition">Dashboard</a>
        @else
        <a href="{{ route('umkm.dashboard') }}" class="bg-maroon-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-maroon-800 transition">Dashboard</a>
        @endif
        <a href="{{ route('logout') }}" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition">
          Logout
        </a>
        @else
        {{-- Tombol untuk Pengunjung (Belum Login) --}}
        <a href="{{ route('login') }}" class="text-maroon-700 font-semibold hover:underline px-2 py-2">
          Masuk
        </a>
        <a href="{{ route('register') }}" class="bg-maroon-700 hover:bg-maroon-800 text-white px-5 py-2 rounded-full font-semibold transition shadow-sm">
          Daftar
        </a>
        @endif
      </div>

    </div>
  </nav>

  {{-- FLASH MESSAGE --}}
  <div class="max-w-7xl mx-auto w-full px-4">
    @if (session('success'))
    <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if (session('error'))
    <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
    @if (session('info'))
    <div class="mt-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-lg">{{ session('info') }}</div>
    @endif
  </div>

  {{-- KONTEN --}}
  <main class="flex-1">
    @yield('content')
  </main>

  {{-- FOOTER --}}
  {{-- FOOTER SEDERHANA --}}
  <footer class="bg-white border-t border-gray-200 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-8 text-center">
      <p class="text-sm text-gray-500">
        Copyright &copy; {{ date('Y') }} UMKMGo. All rights reserved.
      </p>
    </div>
  </footer>
  @yield('scripts')
</body>

</html>