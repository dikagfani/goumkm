@extends('layouts.app')
@section('title', 'Layanan')

@section('content')
{{-- HERO SECTION --}}
<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h1 class="text-5xl font-bold text-gray-900 leading-tight">
        Layanan Digitalisasi<br>untuk UMKM Anda
      </h1>
      <p class="text-gray-600 mt-4 leading-relaxed">
        UMKMGo menyediakan berbagai layanan profesional untuk membantu usaha Anda
        tampil lebih modern, terpercaya, dan mudah ditemukan pelanggan.
      </p>
    </div>
    <div class="rounded-2xl overflow-hidden aspect-[4/3]">
      <img src="{{ asset('images/hero/hero-layanan.webp') }}"
        alt="Layanan Digitalisasi"
        class="w-full h-full object-cover">
    </div>
  </div>
</section>

{{-- DAFTAR LAYANAN (VERTIKAL) --}}
<section class="bg-gray-50 py-16">
  <div class="max-w-6xl mx-auto px-6 space-y-6">
    @foreach (config('umkmgo.deskripsi_layanan') as $index => $layanan)
    @php
    // Data untuk modal
    $modalId = 'modal-' . $index;
    $detailText = match($index) {
    0 => 'Tim desainer profesional kami akan membantu membuat atau meredesain logo usaha Anda. Termasuk 3 konsep awal, revisi hingga 2x, dan file final dalam format PNG, JPG, dan SVG. Cocok untuk UMKM yang ingin membangun identitas visual yang kuat.',
    1 => 'Katalog digital interaktif yang bisa dibagikan via WhatsApp, Instagram, atau website. Berisi foto produk, deskripsi, harga, dan kontak. Format PDF atau web-based, mobile-friendly.',
    2 => 'UMKM Anda akan tampil di posisi paling atas pada halaman beranda UMKMGo selama masa langganan aktif. Meningkatkan visibilitas hingga 5x lebih banyak dilihat pengunjung.',
    3 => 'Sesi konsultasi 1-on-1 via WhatsApp dengan tim digital marketing kami. Membantu Anda merencanakan strategi media sosial, konten, dan branding dasar.',
    default => 'Layanan profesional untuk mendukung digitalisasi usaha Anda.',
    };
    @endphp

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden grid md:grid-cols-[300px_1fr]">
      {{-- Gambar --}}
      <div class="bg-white-200 aspect-[4/3] md:aspect-auto overflow-hidden">
        <img src="{{ asset('images/layanan/' . Str::slug($layanan['nama']) . '.jpg') }}"
          alt="{{ $layanan['nama'] }}"
          class="w-full h-full object-cover">
      </div>

      {{-- Konten --}}
      <div class="p-8 flex flex-col justify-between">
        <div>
          <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $layanan['nama'] }}</h2>
          <p class="text-gray-600 leading-relaxed">{{ $layanan['deskripsi'] }}</p>
        </div>
        <div class="mt-6 flex items-center justify-between">
          <span class="font-bold text-maroon-700">{{ $layanan['estimasi'] }}</span>
          <button onclick="openModal('{{ $modalId }}')"
            class="text-maroon-700 font-semibold hover:underline">
            Selengkapnya →
          </button>
        </div>
      </div>
    </div>

    {{-- MODAL POPUP --}}
    <div id="{{ $modalId }}" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
      <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-8">
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
              <span class="text-4xl">{{ $layanan['emoji'] }}</span>
              <h3 class="text-2xl font-bold text-gray-900">{{ $layanan['nama'] }}</h3>
            </div>
            <button onclick="closeModal('{{ $modalId }}')" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
          </div>

          <p class="text-gray-700 leading-relaxed mb-6">{{ $detailText }}</p>

          <div class="bg-maroon-50 rounded-xl p-4 mb-6">
            <p class="text-sm text-gray-600 mb-1">Estimasi Biaya</p>
            <p class="text-xl font-bold text-maroon-700">{{ $layanan['estimasi'] }}</p>
          </div>

          {{-- Tombol Aksi (conditional) --}}
          @if ($isUMKM)
          <a href="https://wa.me/{{ config('umkmgo.wa_konsultasi') }}?text={{ urlencode('Halo Admin UMKMGo, saya ingin memesan layanan: ' . $layanan['nama']) }}"
            target="_blank"
            class="block w-full bg-maroon-700 hover:bg-maroon-800 text-white text-center py-3 rounded-full font-semibold">
            Pesan Sekarang
          </a>
          @else
          <a href="{{ route('register') }}"
            class="inline-flex items-center justify-center gap-2 w-full bg-maroon-700 hover:bg-maroon-800 text-white text-center py-3 rounded-full font-semibold">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span>Daftar UMKM untuk Memesan</span>
          </a>
          <p class="text-xs text-gray-500 text-center mt-2">Pemesanan layanan khusus untuk UMKM terdaftar.</p>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
</section>

<script>
  function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.style.overflow = '';
  }
  // Tutup modal kalau klik di luar
  document.querySelectorAll('[id^="modal-"]').forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal(modal.id);
    });
  });
  // Tutup dengan tombol ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('[id^="modal-"]:not(.hidden)').forEach(m => closeModal(m.id));
    }
  });
</script>
@endsection