<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'UMKMGo')</title>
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

<body class="min-h-screen grid md:grid-cols-2 bg-white">

  {{-- PANEL KIRI (brand) --}}
  <div class="hidden md:flex flex-col bg-gradient-to-br from-maroon-800 to-maroon-900 text-white p-10">
    <div class="bg-white text-maroon-700 font-bold px-6 py-3 rounded-full w-max text-sm">UMKMGo</div>
    <div class="flex-1 flex flex-col justify-center">
      <h2 class="text-4xl font-bold mb-4">@yield('panel_title','Selamat Datang')</h2>
      <p class="text-maroon-100 max-w-sm">@yield('panel_text','Mewujudkan ekosistem digital UMKM yang terintegrasi — katalog terkurasi & layanan digitalisasi mudah diakses.')</p>
    </div>
    <div class="bg-white/10 rounded-2xl h-44 flex items-center justify-center text-6xl">🏪</div>
  </div>

  {{-- PANEL KANAN (konten) --}}
  <div class="flex flex-col justify-center px-6 sm:px-12 py-10">
    @if (session('success'))<div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm">{{ session('error') }}</div>@endif
    @yield('content')
  </div>
</body>

</html>