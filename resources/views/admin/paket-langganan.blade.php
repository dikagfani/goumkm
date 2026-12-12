@extends('layouts.admin')
@section('title', 'Kelola Paket Langganan — UMKMGo')
@section('page_title', 'Kelola Paket Langganan')

@section('content')
<div class="mb-6 flex items-center justify-between">
  <div>
    <p class="text-sm text-gray-500">Kelola paket layanan premium yang tersedia untuk UMKM.</p>
  </div>
  <button onclick="openModal()" class="bg-maroon-700 hover:bg-maroon-800 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
    <span></span> Tambah Paket
  </button>
</div>

{{-- Alert --}}
@if (session('success'))
<div class="mb-4 bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
@endif

{{-- Tabel --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-600">
      <tr>
        <th class="px-4 py-3 text-left font-semibold">Nama Paket</th>
        <th class="px-4 py-3 text-left font-semibold">Harga</th>
        <th class="px-4 py-3 text-left font-semibold">Durasi</th>
        <th class="px-4 py-3 text-left font-semibold">Status</th>
        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      @forelse ($pakets as $p)
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->nama_paket }}</td>
        <td class="px-4 py-3 text-gold-600 font-bold">Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
        <td class="px-4 py-3">{{ $p->durasi }} bulan</td>
        <td class="px-4 py-3">
          <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $p->status_paket === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
            {{ ucfirst($p->status_paket) }}
          </span>
        </td>
        <td class="px-4 py-3 text-right space-x-2">
          <button type="button"
            class="edit-paket text-blue-600 hover:text-blue-800 text-xs font-semibold"
            data-id="{{ $p->id_paket }}"
            data-nama="{{ $p->nama_paket }}"
            data-harga="{{ $p->harga }}"
            data-durasi="{{ $p->durasi }}"
            data-status="{{ $p->status_paket }}">
            Edit
          </button>
          <form action="{{ route('admin.paket.delete', $p->id_paket) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus paket \'{{ $p->nama_paket }}\'?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada paket langganan.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Modal Tambah/Edit --}}
<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
  <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
    <div class="px-6 py-4 border-b flex items-center justify-between">
      <h3 id="modalTitle" class="font-bold text-lg">Tambah Paket</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    </div>
    <form id="formPaket" method="POST" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Paket</label>
        <input type="text" name="nama_paket" id="nama_paket" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" id="harga" required min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500">
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi (bulan)</label>
          <input type="number" name="durasi" id="durasi" required min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500">
        </div>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
        <select name="status_paket" id="status_paket" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500">
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Batal</button>
        <button type="submit" class="px-4 py-2 bg-maroon-700 hover:bg-maroon-800 text-white rounded-lg text-sm font-semibold">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openModal(paket = null) {
    const modal = document.getElementById('modal');
    const form = document.getElementById('formPaket');
    const title = document.getElementById('modalTitle');

    if (paket) {
      title.textContent = 'Edit Paket';
      form.action = `/admin/paket-langganan/${paket.id_paket}`;

      // Tambah/ubah hidden _method = PUT
      let m = form.querySelector('input[name="_method"]');
      if (!m) {
        m = document.createElement('input');
        m.type = 'hidden';
        m.name = '_method';
        form.appendChild(m);
      }
      m.value = 'PUT';

      // Isi form dari data paket
      document.getElementById('nama_paket').value = paket.nama_paket;
      document.getElementById('harga').value = paket.harga;
      document.getElementById('durasi').value = paket.durasi;
      document.getElementById('status_paket').value = paket.status_paket;
    } else {
      title.textContent = 'Tambah Paket';
      form.action = '/admin/paket-langganan';
      const m = form.querySelector('input[name="_method"]');
      if (m) m.remove();
      form.reset();
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModal() {
    const modal = document.getElementById('modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  // ⬇️ Event delegation untuk tombol Edit (baca dari data-*)
  document.querySelectorAll('.edit-paket').forEach(btn => {
    btn.addEventListener('click', () => {
      openModal({
        id_paket: btn.dataset.id,
        nama_paket: btn.dataset.nama,
        harga: btn.dataset.harga,
        durasi: btn.dataset.durasi,
        status_paket: btn.dataset.status
      });
    });
  });

  document.getElementById('modal').addEventListener('click', (e) => {
    if (e.target.id === 'modal') closeModal();
  });
</script>
@endsection