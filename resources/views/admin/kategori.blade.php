@extends('layouts.admin')
@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-bold text-maroon-800">Daftar Kategori</h2>
    <button onclick="openModal()"
      class="bg-maroon-700 hover:bg-maroon-800 text-white px-5 py-2 rounded-full font-medium">
      + Tambah Kategori
    </button>
  </div>

  <table class="w-full">
    <thead>
      <tr class="border-b border-gray-200 text-left text-sm text-gray-600">
        <th class="pb-3 w-16">No.</th>
        <th class="pb-3">Kategori</th>
        <th class="pb-3">Deskripsi</th>
        <th class="pb-3 w-32">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($kategoris as $i => $k)
      <tr class="border-b border-gray-100">
        <td class="py-4">{{ $i + 1 }}</td>
        <td class="py-4 font-medium">{{ $k->nama_kategori }}</td>
        <td class="py-4 text-sm text-gray-600">{{ $k->deskripsi ?: '-' }}</td>
        <td class="py-4">
          <div class="flex gap-2">
            {{-- Tombol Edit pakai data-attributes (aman dari karakter khusus) --}}
            <button type="button"
              class="btn-edit text-blue-600 hover:text-blue-800 text-xs font-semibold"
              data-id="{{ $k->id_kategori }}"
              data-nama="{{ $k->nama_kategori }}"
              data-deskripsi="{{ $k->deskripsi }}">
              Edit
            </button>
            <form method="POST" action="{{ route('admin.kategori.destroy', $k->id_kategori) }}"
              onsubmit="return confirm('Hapus kategori ini?')">
              @csrf
              @method('DELETE')
              <button class="text-red-600 hover:text-red-800 text-xs font-semibold">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="py-8 text-center text-gray-400">Belum ada kategori.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Modal Tambah/Edit --}}
<div id="modalKategori" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-xl p-6 w-full max-w-md">
    <h3 class="text-lg font-bold mb-4" id="modalTitle">Tambah Kategori</h3>
    <form method="POST" id="formKategori">
      @csrf
      <input type="hidden" name="_method" id="methodInput" value="POST">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Kategori</label>
        <input type="text" name="nama_kategori" id="namaKategori" required
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 outline-none">
      </div>
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsiKategori" rows="3"
          class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-maroon-500 outline-none"></textarea>
      </div>
      <div class="flex gap-3 justify-end">
        <button type="button" onclick="closeModal()"
          class="px-4 py-2 rounded-lg border">Batal</button>
        <button class="bg-maroon-700 hover:bg-maroon-800 text-white px-4 py-2 rounded-lg">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  const form = document.getElementById('formKategori');
  const modal = document.getElementById('modalKategori');
  const title = document.getElementById('modalTitle');
  const method = document.getElementById('methodInput');
  const namaInput = document.getElementById('namaKategori');
  const deskInput = document.getElementById('deskripsiKategori');

  function openModal() {
    title.textContent = 'Tambah Kategori';
    method.value = 'POST';
    form.action = '{{ route("admin.kategori.store") }}';
    namaInput.value = '';
    deskInput.value = '';
    modal.classList.remove('hidden');
  }

  function closeModal() {
    modal.classList.add('hidden');
  }

  // Event delegation untuk tombol Edit
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama;
      const desk = btn.dataset.deskripsi || '';
      title.textContent = 'Edit Kategori';
      method.value = 'PUT';
      form.action = '/admin/kategori/' + id;
      namaInput.value = nama;
      deskInput.value = desk;
      modal.classList.remove('hidden');
    });
  });

  // Tutup modal kalau klik di luar
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
</script>
@endsection