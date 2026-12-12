<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin — UMKMGo')</title>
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

<body class="bg-gray-50 min-h-screen flex">

  <!--SIDEBAR -->
  <aside class="w-64 bg-white border-r border-gray-200 flex flex-col min-h-screen">
    {{-- Logo --}}
    <div class="p-6 border-b border-gray-200">
      <a href="{{ route('home') }}" class="block group">
        <div class="bg-maroon-700 group-hover:bg-maroon-800 text-white font-bold px-6 py-3 rounded-full text-center transition">
          Kembali ke Beranda
        </div>
      </a>
    </div>

    <!--Menu -->
    <nav class="flex-1 p-4 space-y-2">
      <a href="{{ route('admin.dashboard') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-maroon-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        <span>|</span> Dashboard
      </a>
      <a href="{{ route('admin.kelola.umkm') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.kelola.umkm*') ? 'bg-maroon-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        <span>|</span> Kelola UMKM
      </a>
      <a href="{{ route('admin.verifikasi.pembayaran') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.verifikasi.pembayaran*') ? 'bg-maroon-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        <span>|</span> Verifikasi Pembayaran
      </a>
      <a href="{{ route('admin.kategori') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.kategori*') ? 'bg-maroon-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        <span>|</span> Kategori
      </a>
      <a href="{{ route('admin.paket') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.paket*') ? 'bg-maroon-700 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        <span>|</span> Paket Langganan
      </a>
    </nav>


    <!--Logout-->
    <div class="p-4 border-t border-gray-200">
      <a href="{{ route('logout') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
        <span>|</span> Logout
      </a>
    </div>
  </aside>

  <!--MAIN CONTENT-->
  <div class="flex-1 flex flex-col">
    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
      <h1 class="text-xl font-bold text-gray-800">@yield('page_title', 'Dashboard')</h1>
      <div class="flex items-center gap-2 text-gray-600">
        <span><svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
          </svg></span>
        <span class="font-medium">{{ session('nama') }}</span>
      </div>
    </header>

    <!--Flash Messages}} -->
    <div class="px-8 py-4">
      @if (session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
      @endif
      @if (session('error'))
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
      @endif
    </div>

    <!--Content-->
    <main class="flex-1 px-8 pb-8">
      @yield('content')
    </main>
  </div>

</body>

</html>