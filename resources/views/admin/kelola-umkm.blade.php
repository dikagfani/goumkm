@extends('layouts.admin')
@section('title', 'Kelola UMKM')
@section('page_title', 'Kelola UMKM')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
  <table class="w-full">
    <thead>
      <tr class="border-b border-gray-200 text-left text-sm text-gray-600">
        <th class="pb-3">Nama UMKM</th>
        <th class="pb-3">Kategori</th>
        <th class="pb-3">Paket</th>
        <th class="pb-3">Status Bayar</th>
        <th class="pb-3">Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($umkms as $umkm)
      @php
      $langganan = $umkm->langganans()->where('status_langganan', 'aktif')->first();
      $pembayaran = $langganan ? $langganan->pembayarans()->latest()->first() : null;
      $statusColor = match($umkm->status_verifikasi) {
      'terverifikasi' => 'bg-green-100 text-green-700',
      'menunggu' => 'bg-yellow-100 text-yellow-700',
      'ditolak' => 'bg-red-100 text-red-700',
      default => 'bg-gray-100 text-gray-700',
      };
      $isSelected = isset($selectedUmkm) && $selectedUmkm->id_umkm === $umkm->id_umkm;
      @endphp
      <tr class="border-b border-gray-100 hover:bg-gray-50 cursor-pointer {{ $isSelected ? 'bg-maroon-50' : '' }}"
        data-href="{{ route('admin.kelola.umkm.detail', $umkm->id_umkm) }}"
        onclick="window.location.href = this.dataset.href">
        <td class="py-4 font-medium">{{ $umkm->nama_umkm }}</td>
        <td class="py-4">{{ $umkm->kategori->nama_kategori ?? '-' }}</td>
        <td class="py-4">{{ $langganan ? $langganan->paketLangganan->nama_paket : '-' }}</td>
        <td class="py-4">
          @if (!$langganan)
          <span class="text-gray-400">Belum Langganan</span>
          @elseif ($pembayaran && $pembayaran->status_pembayaran === 'berhasil')
          <span class="text-green-600">Lunas</span>
          @elseif ($pembayaran && $pembayaran->status_pembayaran === 'menunggu')
          <span class="text-orange-600">Menunggu</span>
          @else
          <span class="text-red-600">Ditolak</span>
          @endif
        </td>
        <td class="py-4">
          <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
            {{ ucfirst($umkm->status_verifikasi) }}
          </span>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="py-8 text-center text-gray-400">Tidak ada UMKM terdaftar.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- DETAIL PANEL (2 Card) --}}
@if (isset($selectedUmkm) && $selectedUmkm)
@php
$langSel = $selectedUmkm->langganans()->where('status_langganan', 'aktif')->first();
$paySel = $langSel ? $langSel->pembayarans()->latest()->first() : null;
@endphp
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  {{-- Card Kiri: Info UMKM --}}
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold text-lg mb-4 text-maroon-800">Detail UMKM</h3>
    <div class="space-y-3">
      <div>
        <p class="text-xs text-gray-500">Nama Usaha</p>
        <p class="font-medium">{{ $selectedUmkm->nama_umkm }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500">Kategori</p>
        <p class="font-medium">{{ $selectedUmkm->kategori->nama_kategori ?? '-' }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500">Deskripsi</p>
        <p class="text-sm text-gray-700">{{ $selectedUmkm->deskripsi ?: '-' }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500">Alamat</p>
        <p class="text-sm text-gray-700">{{ $selectedUmkm->alamat ?: '-' }}</p>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <p class="text-xs text-gray-500">WhatsApp</p>
          <p class="text-sm text-gray-700">{{ $selectedUmkm->no_whatsapp ?: '-' }}</p>
        </div>
        <div>
          <p class="text-xs text-gray-500">Instagram</p>
          <p class="text-sm text-gray-700">{{ $selectedUmkm->instagram ? '@' . $selectedUmkm->instagram : '-' }}</p>
        </div>
      </div>
      @if ($selectedUmkm->fotoUmkms->isNotEmpty())
      <div>
        <p class="text-xs text-gray-500 mb-2">Foto</p>
        <img src="{{ asset('uploads/foto/' . $selectedUmkm->fotoUmkms->first()->nama_file) }}"
          class="w-full h-40 object-cover rounded-lg">
      </div>
      @endif
    </div>
  </div>

  {{-- Card Kanan: Info Langganan + Aksi --}}
  <div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold text-lg mb-4 text-maroon-800">Status Langganan</h3>
    @if ($langSel)
    <div class="space-y-3">
      <div>
        <p class="text-xs text-gray-500">Paket</p>
        <p class="font-medium">{{ $langSel->paketLangganan->nama_paket }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500">Periode</p>
        <p class="text-sm">{{ \Carbon\Carbon::parse($langSel->tanggal_mulai)->format('d M Y') }} — {{ \Carbon\Carbon::parse($langSel->tanggal_berakhir)->format('d M Y') }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500">Status Pembayaran</p>
        <p class="font-medium {{ ($paySel->status_pembayaran ?? '') === 'berhasil' ? 'text-green-600' : 'text-orange-600' }}">
          {{ ucfirst($paySel->status_pembayaran ?? 'Belum Ada') }}
        </p>
      </div>
      @if ($paySel && $paySel->status_pembayaran === 'menunggu')
      <div class="pt-4 border-t border-gray-200">
        <p class="text-xs text-gray-500 mb-2">Bukti Transfer</p>
        <a href="{{ route('admin.lihat.bukti', $paySel->bukti_pembayaran) }}" target="_blank"
          class="block bg-gray-100 rounded-lg p-4 text-center text-sm hover:bg-gray-200">
          📄 Lihat Bukti
        </a>
      </div>
      @endif
    </div>
    @else
    <div class="bg-gray-50 rounded-lg p-6 text-center">
      <p class="text-gray-500">UMKM ini belum berlangganan paket premium.</p>
    </div>
    @endif

    {{-- Tombol Setuju/Tolak (hanya jika status menunggu) --}}
    @if ($selectedUmkm->status_verifikasi === 'menunggu')
    <div class="mt-6 pt-6 border-t border-gray-200 flex gap-3">
      <form method="POST" action="{{ route('admin.approve.umkm', $selectedUmkm->id_umkm) }}"
        onsubmit="return confirm('Setujui UMKM ini?')">
        @csrf
        <button class="bg-maroon-700 hover:bg-maroon-800 text-white px-6 py-2 rounded-full font-medium">Setuju</button>
      </form>
      <form method="POST" action="{{ route('admin.reject.umkm', $selectedUmkm->id_umkm) }}"
        onsubmit="return confirm('Tolak UMKM ini?')">
        @csrf
        <button class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-full font-medium">Tolak</button>
      </form>

      @endif
      <form method="POST" action="{{ route('admin.kelola.umkm.delete', $selectedUmkm->id_umkm) }}"
        onsubmit="return confirm('YAKIN HAPUS \'{{ $selectedUmkm->nama_umkm }}\'? Seluruh langganan, pembayaran, dan foto akan ikut terhapus permanen.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-full font-medium">Hapus UMKM</button>
      </form>
    </div>
  </div>
</div>
@else
<div class="bg-white rounded-xl shadow-sm p-12 text-center text-gray-400">
  <p>Klik salah satu UMKM di tabel untuk melihat detail.</p>
</div>
@endif
@endsection