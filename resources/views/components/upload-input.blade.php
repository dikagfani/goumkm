@props([
'name' => 'foto',
'label' => 'Upload Gambar',
'accept' => 'image/*',
'maxMb' => 2,
'hint' => 'Klik atau seret file ke sini (JPG/PNG, maks 2MB)',
])

<div class="umkmgo-upload" data-max="{{ $maxMb }}">

  {{-- ⚠️ INI YANG SEBELUMNYA HILANG — INPUT FILE ASLI --}}
  <input type="file" name="{{ $name }}" accept="{{ $accept }}" class="hidden">

  <label class="block text-sm font-medium mb-1">{{ $label }}</label>

  {{-- Dropzone --}}
  <div class="uz-drop cursor-pointer rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 transition hover:border-maroon-400">

    {{-- STATE KOSONG --}}
    <div class="uz-empty flex flex-col items-center justify-center gap-2 py-8 px-4 text-center text-gray-500">
      <span class="text-2xl">
        <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
          <circle cx="8.5" cy="8.5" r="1.5"></circle>
          <polyline points="21 15 16 10 5 21"></polyline>
          <line x1="12" y1="7" x2="12" y2="13"></line>
          <polyline points="9 10 12 7 15 10"></polyline>
        </svg>
      </span>
      <span class="text-sm">{{ $hint }}</span>
    </div>

    {{-- STATE TERISI --}}
    <div class="uz-filled hidden items-center gap-3 p-3">
      <div class="relative w-16 h-16 rounded-lg overflow-hidden bg-white border flex-shrink-0">
        <img class="uz-preview w-full h-full object-cover hidden">
        <div class="uz-doc w-full h-full flex items-center justify-center text-2xl hidden">📄</div>
        <span class="absolute bottom-0 right-0 bg-green-500 text-white text-[10px] px-1.5 py-0.5 rounded-tl-lg font-bold">✓</span>
      </div>
      <div class="flex-1 min-w-0">
        <p class="uz-name text-sm font-medium truncate text-maroon-800"></p>
        <p class="uz-size text-xs text-gray-500"></p>
      </div>
      <button type="button" class="uz-clear text-gray-400 hover:text-red-600 px-2 text-lg leading-none" title="Hapus">✕</button>
    </div>
  </div>

  <p class="uz-error hidden mt-1 text-sm text-red-600"></p>
</div>

@once
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const fmt = b => b < 1024 ? b + ' B' :
      b < 1048576 ? (b / 1024).toFixed(0) + ' KB' :
      (b / 1048576).toFixed(1) + ' MB';

    document.querySelectorAll('.umkmgo-upload').forEach(zone => {
      const input = zone.querySelector('input[type=file]');
      const drop = zone.querySelector('.uz-drop');
      const empty = zone.querySelector('.uz-empty');
      const filled = zone.querySelector('.uz-filled');
      const img = zone.querySelector('.uz-preview');
      const doc = zone.querySelector('.uz-doc');
      const nameEl = zone.querySelector('.uz-name');
      const sizeEl = zone.querySelector('.uz-size');
      const errEl = zone.querySelector('.uz-error');
      const clear = zone.querySelector('.uz-clear');
      const max = parseFloat(zone.dataset.max) || 2;

      if (!input || !drop) return; // safety guard

      const showErr = m => {
        errEl.textContent = m;
        errEl.classList.remove('hidden');
      };
      const hideErr = () => {
        errEl.classList.add('hidden');
      };

      const reset = () => {
        filled.classList.add('hidden');
        filled.classList.remove('flex');
        empty.classList.remove('hidden');
        img.classList.add('hidden');
        img.removeAttribute('src');
        doc.classList.add('hidden');
        drop.classList.remove('border-maroon-500', 'bg-maroon-50');
        drop.classList.add('border-gray-300', 'bg-gray-100');
      };

      const render = f => {
        hideErr();
        if (!f) {
          reset();
          return;
        }
        if (f.size > max * 1048576) {
          input.value = '';
          reset();
          return showErr(`Ukuran file melebihi ${max}MB.`);
        }

        nameEl.textContent = f.name;
        sizeEl.textContent = fmt(f.size);
        if (f.type.startsWith('image/')) {
          img.src = URL.createObjectURL(f);
          img.classList.remove('hidden');
          doc.classList.add('hidden');
        } else {
          img.classList.add('hidden');
          doc.classList.remove('hidden');
        }
        empty.classList.add('hidden');
        filled.classList.remove('hidden');
        filled.classList.add('flex');
        drop.classList.add('border-maroon-500', 'bg-maroon-50');
        drop.classList.remove('border-gray-300', 'bg-gray-100');
      };

      input.addEventListener('change', () => render(input.files[0]));
      drop.addEventListener('click', e => {
        if (!e.target.closest('.uz-clear')) input.click();
      });
      clear.addEventListener('click', e => {
        e.stopPropagation();
        input.value = '';
        reset();
      });

      ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, e => {
        e.preventDefault();
        drop.classList.add('border-maroon-500', 'bg-maroon-50');
      }));
      ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => {
        e.preventDefault();
        if (ev === 'dragleave' || !e.dataTransfer.files.length) {
          if (ev === 'dragleave') render(input.files[0]);
          return;
        }
        input.files = e.dataTransfer.files;
        render(input.files[0]);
      }));
    });
  });
</script>
@endonce