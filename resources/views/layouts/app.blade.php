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
  <nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
        UMKM<span class="text-orange-500">Go</span>
      </a>

      <div class="flex items-center gap-4 text-sm">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a>
        <a href="{{ route('layanan') }}" class="hover:text-indigo-600">Layanan</a>

        @if (session('user_id'))
        <span class="hidden sm:inline text-gray-500">Halo, {{ session('nama') }}</span>
        @if (session('role') === 'admin')
        <a href="{{ route('admin.dashboard') }}"
          class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700">Dashboard Admin</a>
        @else
        <a href="{{ route('umkm.dashboard') }}"
          class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700">Dashboard</a>
        @endif
        <a href="{{ route('logout') }}" class="text-red-500 hover:underline">Logout</a>
        @else
        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-indigo-600 text-indigo-600 hover:bg-indigo-50">Masuk</a>
        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-orange-500 text-white hover:bg-orange-600">Daftar UMKM</a>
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
  <footer class="bg-gray-800 text-gray-300 text-center py-6 mt-10 text-sm">
    &copy; {{ date('Y') }} UMKMGo — Pusat Informasi & Digitalisasi UMKM
  </footer>

  @yield('scripts')
</body>

</html>