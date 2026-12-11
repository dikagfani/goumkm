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

  {{-- PANEL KIRI --}}
  <div class="hidden md:flex flex-col justify-between gap-6 bg-gradient-to-br from-maroon-700 via-maroon-800 to-maroon-900 text-white p-8 lg:p-12 relative overflow-hidden">

    {{-- Latar: motif batik kawung + cahaya emas --}}
    <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-[0.07]" aria-hidden="true">
      <defs>
        <pattern id="kawung" width="48" height="48" patternUnits="userSpaceOnUse">
          <g fill="none" stroke="#E3C77A" stroke-width="1.5">
            <circle cx="0" cy="0" r="24" />
            <circle cx="48" cy="0" r="24" />
            <circle cx="0" cy="48" r="24" />
            <circle cx="48" cy="48" r="24" />
            <circle cx="24" cy="24" r="3" />
          </g>
        </pattern>
      </defs>
      <rect width="100%" height="100%" fill="url(#kawung)" />
    </svg>
    <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-96 h-96 rounded-full blur-3xl pointer-events-none" style="background: rgba(212,175,55,.18)"></div>

    {{-- Logo --}}
    <a href="{{ url('/') }}" class="relative z-10 bg-white px-5 py-2.5 rounded-full w-max shadow-lg inline-flex items-center">
      <img src="{{ asset('images/logo.png') }}" alt="UMKMGo" class="h-7 w-auto object-contain">
    </a>

    {{-- Teks utama --}}
    <div class="relative z-10 my-auto w-full max-w-sm mx-auto">
      <h2 class="text-4xl lg:text-5xl font-bold leading-tight tracking-tight mb-4">@yield('panel_title','Selamat Datang')</h2>
      <div class="w-16 h-1 rounded-full mb-5" style="background:#D4AF37"></div>
      <p class="text-maroon-100 leading-relaxed">@yield('panel_text','Mewujudkan ekosistem digital UMKM yang terintegrasi — katalog terkurasi & layanan digitalisasi mudah diakses.')</p>
    </div>

    {{-- Ilustrasi --}}
    <div class="relative z-10 flex justify-center">
      <svg class="w-60 md:w-64 lg:w-72 max-w-full h-auto" viewBox="0 0 280 200" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <style>
          .umkm-float {
            animation: umkm-float 4s ease-in-out infinite;
          }

          @keyframes umkm-float {
            50% {
              transform: translateY(-5px);
            }
          }

          @media (prefers-reduced-motion: reduce) {
            .umkm-float {
              animation: none;
            }
          }
        </style>

        <ellipse cx="128" cy="182" rx="112" ry="9" fill="#000" fill-opacity=".22" />

        {{-- Bangunan --}}
        <rect x="46" y="78" width="148" height="102" rx="4" fill="#FBF0F1" />
        <rect x="58" y="42" width="124" height="22" rx="5" fill="#3D0A12" stroke="#E3C77A" stroke-width="2" />
        <text x="120" y="57" text-anchor="middle" font-size="10.5" font-weight="700" letter-spacing="1.2" fill="#E3C77A">UMKMGO</text>

        {{-- Pintu --}}
        <rect x="60" y="112" width="36" height="68" rx="3" fill="#7A1C2B" />
        <rect x="66" y="119" width="24" height="26" rx="2" fill="#F6DDE0" fill-opacity=".35" />
        <circle cx="89" cy="153" r="2.5" fill="#E3C77A" />

        {{-- Etalase berisi produk --}}
        <rect x="106" y="112" width="76" height="48" rx="3" fill="#540F1A" />
        <path d="M110 136H178" stroke="#E3C77A" stroke-width="2" />
        <g fill="#D4AF37">
          <rect x="115" y="122" width="10" height="13" rx="2" />
          <rect x="130" y="126" width="14" height="9" rx="4" />
          <rect x="152" y="120" width="8" height="15" rx="3" />
          <circle cx="121" cy="152" r="6" />
          <rect x="136" y="146" width="12" height="12" rx="2" />
          <path d="M156 158L164 144L172 158Z" />
        </g>

        {{-- Kanopi bergelombang --}}
        <path d="M36 98L52 70H188L204 98Z" fill="#D4AF37" />
        <path d="M36 98a12 10 0 0 0 24 0a12 10 0 0 0 24 0a12 10 0 0 0 24 0a12 10 0 0 0 24 0a12 10 0 0 0 24 0a12 10 0 0 0 24 0a12 10 0 0 0 24 0Z" fill="#E3C77A" />
        <path d="M76 70L66 98M104 70L99 98M136 70L141 98M164 70L174 98" stroke="#FBF0F1" stroke-width="4.5" stroke-opacity=".8" />

        {{-- Ponsel dengan grafik penjualan --}}
        <g class="umkm-float">
          <rect x="198" y="66" width="58" height="104" rx="11" fill="#3D0A12" stroke="#E3C77A" stroke-width="2.5" />
          <path d="M218 74H236" stroke="#E3C77A" stroke-width="2.5" />
          <path d="M211 128V116M227 128V105M243 128V92" stroke="#D4AF37" stroke-width="9" />
          <rect x="208" y="143" width="38" height="14" rx="7" fill="#D4AF37" />
          <path d="M221 150l4 4l8-8" stroke="#3D0A12" stroke-width="2.5" />
        </g>

        <path d="M20 180H262" stroke="#D4AF37" stroke-width="2.5" stroke-opacity=".7" />

        {{-- Tanaman pot --}}
        <path d="M29 162C14 156 17 140 29 150C28 134 46 138 34 156C48 146 50 164 33 164Z" fill="#E3C77A" fill-opacity=".8" />
        <path d="M23 164H43L39 180H27Z" fill="#D4AF37" />
      </svg>
    </div>

  </div>


  {{-- PANEL KANAN --}}
  <div class="flex flex-col justify-center px-6 sm:px-12 py-10">
    @if (session('success'))<div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm">{{ session('error') }}</div>@endif
    @yield('content')
  </div>
</body>

</html>