{{-- resources/views/admin/galeri/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.galeri.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Tambah Galeri</h1>
      <p class="text-xs sm:text-sm text-gray-500">Tambahkan foto baru ke galeri</p>
    </div>
  </div>

  {{-- ERRORS --}}
  @if($errors->any())
  <div class="flex items-start gap-3 bg-red-50 border border-red-200
              text-red-800 text-sm px-4 py-3 rounded-xl mb-5">
    <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667
               1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464
               0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div>
      <p class="font-semibold mb-1">Terdapat kesalahan:</p>
      <ul class="list-disc pl-4 space-y-0.5">
        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
      </ul>
    </div>
  </div>
  @endif

  <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- Field status tersembunyi — default published --}}
    <input type="hidden" name="status" value="published">

    {{-- INFORMASI GALERI --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">Informasi Galeri</p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Nama Album <span class="text-red-500">*</span>
        </label>
        <input type="text" name="nama_album" value="{{ old('nama_album') }}"
               placeholder="Contoh: Kegiatan Bersih Lingkungan 2025"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('nama_album') border-red-400 @enderror">
        @error('nama_album')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Kategori <span class="text-red-500">*</span>
          </label>
          <select name="kategori"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500
                         @error('kategori') border-red-400 @enderror">
            <option value="">-- Pilih Kategori --</option>
            <option value="kegiatan"    {{ old('kategori')=='kegiatan'    ? 'selected':'' }}>Kegiatan</option>
            <option value="prestasi"    {{ old('kategori')=='prestasi'    ? 'selected':'' }}>Prestasi</option>
            <option value="dokumentasi" {{ old('kategori')=='dokumentasi' ? 'selected':'' }}>Dokumentasi</option>
            <option value="lainnya"     {{ old('kategori')=='lainnya'     ? 'selected':'' }}>Lainnya</option>
          </select>
          @error('kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Tanggal Kegiatan <span class="text-red-500">*</span>
          </label>
          <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan') }}"
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('tanggal_kegiatan') border-red-400 @enderror">
          @error('tanggal_kegiatan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3"
                  placeholder="Ceritakan sedikit tentang kegiatan ini..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('deskripsi') }}</textarea>
      </div>
    </div>

    {{-- UPLOAD FOTO --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">Upload Foto</p>

      {{-- Foto Utama --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Foto Utama <span class="text-red-500">*</span>
        </label>
        <label class="block border-2 border-dashed border-green-200 rounded-xl p-6 text-center
                      bg-green-50/50 hover:border-green-500 hover:bg-green-50 transition cursor-pointer relative">
          <input type="file" name="foto" accept="image/*"
                 class="absolute inset-0 opacity-0 cursor-pointer"
                 onchange="previewImg(this,'prevFoto','fotoWrap')">
          <svg class="w-9 h-9 mx-auto mb-2 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
            <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15l-5-5-9 9"/>
          </svg>
          <p class="text-sm text-gray-600"><strong class="text-green-800">Klik atau seret</strong> foto ke sini</p>
          <p class="text-xs text-green-300 mt-1">JPG, PNG, WEBP — Maks. 10 MB</p>
        </label>
        <div class="mt-2 hidden" id="fotoWrap">
          <img id="prevFoto" src="" alt="Preview" class="max-h-44 rounded-xl border border-gray-200">
        </div>
        @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Foto Tambahan --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Foto Tambahan <span class="font-normal text-green-400 text-xs">(opsional, bisa pilih banyak sekaligus)</span>
        </label>
        <label class="block border-2 border-dashed border-green-200 rounded-xl p-6 text-center
                      bg-green-50/50 hover:border-green-500 hover:bg-green-50 transition cursor-pointer relative">
          <input type="file" name="foto_tambahan[]" accept="image/*" multiple
                 class="absolute inset-0 opacity-0 cursor-pointer"
                 onchange="previewMultiple(this,'multiWrap')">
          <svg class="w-9 h-9 mx-auto mb-2 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
            <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15l-5-5-9 9"/>
          </svg>
          <p class="text-sm text-gray-600"><strong class="text-green-800">Klik atau seret</strong> beberapa foto sekaligus</p>
          <p class="text-xs text-green-300 mt-1">JPG, PNG, WEBP — Maks. 10 MB per foto</p>
        </label>
        <p id="multiCounter" class="text-xs font-semibold text-green-700 mt-2 hidden"></p>
        <div id="multiWrap" class="flex flex-wrap gap-2 mt-2"></div>
      </div>
    </div>

    {{-- TOMBOL --}}
    <div class="flex flex-col sm:flex-row gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-green-700 hover:bg-green-800 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow order-1">
        Simpan Galeri
      </button>
      <a href="{{ route('admin.galeri.index') }}"
         class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                text-gray-600 text-sm font-semibold py-2.5 rounded-xl transition order-2">
        Batal
      </a>
    </div>

  </form>
</div>

<script>
function previewImg(input, imgId, wrapId) {
  const wrap = document.getElementById(wrapId);
  const img  = document.getElementById(imgId);
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; wrap.classList.remove('hidden'); };
    reader.readAsDataURL(input.files[0]);
  }
}

function previewMultiple(input, wrapId) {
  const wrap = document.getElementById(wrapId);
  const counter = document.getElementById('multiCounter');
  wrap.innerHTML = '';

  const files = Array.from(input.files);
  let totalSize = 0;

  files.forEach(file => {
    totalSize += file.size;
    const reader = new FileReader();
    reader.onload = e => {
      const box = document.createElement('div');
      box.className = 'relative';
      box.innerHTML = `
        <img src="${e.target.result}" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
        <span class="absolute bottom-1 left-1 right-1 bg-black/60 text-white text-[9px] px-1 py-0.5 rounded truncate text-center">${file.name}</span>
      `;
      wrap.appendChild(box);
    };
    reader.readAsDataURL(file);
  });

  if (files.length > 0) {
    const totalMB = (totalSize / (1024 * 1024)).toFixed(1);
    counter.classList.remove('hidden');
    counter.textContent = `📷 ${files.length} foto dipilih — total ${totalMB} MB`;
    counter.classList.toggle('text-red-500', totalSize > 190 * 1024 * 1024);
    counter.classList.toggle('text-green-700', totalSize <= 190 * 1024 * 1024);
    if (totalSize > 190 * 1024 * 1024) {
      counter.textContent += ' ⚠️ Terlalu besar! Kurangi jumlah/ukuran foto.';
    }
  } else {
    counter.classList.add('hidden');
  }
}

document.querySelector('form').addEventListener('submit', function(e) {
  const multiInput = document.querySelector('input[name="foto_tambahan[]"]');
  if (multiInput.files.length > 0) {
    const totalSize = Array.from(multiInput.files).reduce((sum, f) => sum + f.size, 0);
    if (totalSize > 190 * 1024 * 1024) {
      e.preventDefault();
      alert('Total ukuran foto tambahan terlalu besar (maks. sekitar 190 MB per upload). Kurangi jumlah atau ukuran foto lalu coba lagi.');
    }
  }
});
</script>
@endsection
