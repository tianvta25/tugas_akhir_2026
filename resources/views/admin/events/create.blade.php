{{-- resources/views/admin/events/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Event')

@section('content')
<div class="p-4 sm:p-6 max-w-5xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.events.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Tambah Event Baru</h1>
      <p class="text-xs sm:text-sm text-gray-500">Isi form di bawah untuk membuat event baru</p>
    </div>
  </div>

  {{-- ERRORS --}}
  @if($errors->any())
  <div class="flex items-start gap-3 bg-red-50 border border-red-200
              text-red-800 text-sm px-4 py-3 rounded-xl mb-5">
    <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

  <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

      {{-- ===== KOLOM KIRI ===== --}}
      <div class="lg:col-span-2 space-y-5">

        {{-- Informasi Event --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest">Informasi Event</p>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Judul Event <span class="text-red-500">*</span>
            </label>
            <input type="text" name="judul" value="{{ old('judul') }}"
                   placeholder="Contoh: Penanaman Mangrove Bersama Zwageri"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-green-500
                          @error('judul') border-red-400 @enderror">
            @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Deskripsi <span class="text-red-500">*</span>
            </label>
            <textarea name="deskripsi" rows="6"
                      placeholder="Deskripsi lengkap kegiatan..."
                      class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                             focus:outline-none focus:ring-2 focus:ring-green-500 resize-none
                             @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Lokasi <span class="text-red-500">*</span>
            </label>
            <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                   placeholder="Contoh: Pantai Tanjung Batu, Ketapang"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-green-500
                          @error('lokasi') border-red-400 @enderror">
            @error('lokasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Tanggal Mulai <span class="text-red-500">*</span>
              </label>
              <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('tanggal_mulai') border-red-400 @enderror">
              @error('tanggal_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Tanggal Selesai <span class="font-normal text-gray-400">(opsional)</span>
              </label>
              <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('tanggal_selesai') border-red-400 @enderror">
              @error('tanggal_selesai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Waktu Mulai <span class="font-normal text-gray-400">(opsional)</span>
              </label>
              <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('waktu_mulai') border-red-400 @enderror">
              @error('waktu_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Waktu Selesai <span class="font-normal text-gray-400">(opsional)</span>
              </label>
              <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('waktu_selesai') border-red-400 @enderror">
              @error('waktu_selesai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
          </div>
        </div>

        {{-- Pengaturan Pendaftaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-4">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest">Pengaturan Pendaftaran</p>

          <label class="flex items-center gap-3 bg-gray-50 rounded-xl px-4 py-3 cursor-pointer">
            <input type="hidden" name="buka_pendaftaran" value="0">
            <input type="checkbox" name="buka_pendaftaran" value="1" id="bukaPendaftaran"
                   {{ old('buka_pendaftaran') ? 'checked' : '' }}
                   onchange="togglePendaftaran(this)"
                   class="w-4 h-4 accent-green-700">
            <div>
              <p class="text-sm font-semibold text-gray-800" id="labelBuka">Pendaftaran Ditutup</p>
              <p class="text-xs text-gray-500">Aktifkan untuk membuka pendaftaran peserta pada event ini.</p>
            </div>
          </label>

          <div id="pendaftaranFields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ old('buka_pendaftaran') ? '' : 'hidden' }}">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Kuota Peserta</label>
              <input type="number" name="kuota" min="1" value="{{ old('kuota') }}"
                     placeholder="Contoh: 50"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('kuota') border-red-400 @enderror">
              <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ada batas kuota.</p>
              @error('kuota')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Batas Waktu Pendaftaran</label>
              <input type="datetime-local" name="batas_daftar" value="{{ old('batas_daftar') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('batas_daftar') border-red-400 @enderror">
              <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ada batas waktu.</p>
              @error('batas_daftar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
          </div>
        </div>

        {{-- Evaluasi Kegiatan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-4">Evaluasi Kegiatan</p>
          <label class="flex items-center gap-3 bg-gray-50 rounded-xl px-4 py-3 cursor-pointer">
            <input type="hidden" name="buka_evaluasi" value="0">
            <input type="checkbox" name="buka_evaluasi" value="1"
                   {{ old('buka_evaluasi') ? 'checked' : '' }}
                   class="w-4 h-4 accent-green-700">
            <div>
              <p class="text-sm font-semibold text-gray-800">Tampilkan tombol "Berikan Evaluasi" di halaman publik</p>
              <p class="text-xs text-gray-500">Aktifkan setelah kegiatan selesai dan Anda siap menerima evaluasi peserta.</p>
            </div>
          </label>
        </div>

      </div>

      {{-- ===== KOLOM KANAN ===== --}}
      <div class="space-y-5">

        {{-- Gambar Event --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-3">Gambar Event</p>
          <label class="block border-2 border-dashed border-green-200 rounded-xl p-5 text-center
                        bg-green-50/50 hover:border-green-500 hover:bg-green-50 transition cursor-pointer relative">
            <input type="file" name="gambar" accept="image/*"
                   class="absolute inset-0 opacity-0 cursor-pointer"
                   onchange="previewImage(this)">
            <svg class="w-8 h-8 mx-auto mb-2 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
              <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15l-5-5-9 9"/>
            </svg>
            <p class="text-xs text-gray-600"><strong class="text-green-800">Klik atau seret</strong> gambar ke sini</p>
            <p class="text-xs text-green-300 mt-1">JPG/PNG, maks 2MB</p>
          </label>
          <div id="preview-container" class="hidden mt-2">
            <img id="preview-img" src="" alt="Preview" class="w-full max-h-44 object-cover rounded-xl border border-gray-200">
          </div>
          @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Galeri Kegiatan Terkait --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">Galeri Kegiatan Terkait</p>
          <p class="text-xs text-gray-500 mb-3">
            Pilih album galeri yang berhubungan dengan event ini (bisa lebih dari satu).
          </p>

          @if($galeris->isEmpty())
            <p class="text-xs text-gray-400">Belum ada album galeri. Tambahkan galeri terlebih dahulu di menu Galeri.</p>
          @else
            <div class="max-h-64 overflow-y-auto flex flex-col gap-2">
              @foreach($galeris as $g)
              <label class="flex items-center gap-2.5 p-2 border border-gray-100 rounded-xl cursor-pointer hover:bg-gray-50 transition">
                <input type="checkbox" name="galeri_ids[]" value="{{ $g->id }}"
                       {{ collect(old('galeri_ids'))->contains($g->id) ? 'checked' : '' }}
                       class="w-4 h-4 accent-green-700 flex-shrink-0">
                @if($g->foto)
                  <img src="{{ Storage::url($g->foto) }}" class="w-10 h-10 object-cover rounded-lg flex-shrink-0">
                @endif
                <div class="text-xs min-w-0">
                  <p class="font-semibold text-gray-700 truncate">{{ $g->nama_album }}</p>
                  <p class="text-green-500">{{ ucfirst($g->kategori) }}</p>
                </div>
              </label>
              @endforeach
            </div>
          @endif
          @error('galeri_ids')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
        </div>

        {{-- Pengaturan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-4">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest">Pengaturan</p>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Kategori <span class="text-red-500">*</span>
            </label>
            <select name="kategori"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-green-500
                           @error('kategori') border-red-400 @enderror">
              <option value="">-- Pilih Kategori --</option>
              @foreach($kategoris as $kat)
                <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
              @endforeach
            </select>
            @error('kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Status <span class="text-red-500">*</span>
            </label>
            <div class="flex gap-2">
              <label class="flex-1">
                <input type="radio" name="status" value="draft" class="peer hidden"
                       {{ old('status', 'draft') === 'draft' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500
                            cursor-pointer transition peer-checked:bg-green-700 peer-checked:text-white peer-checked:border-green-700">
                  <i class="ti ti-pencil"></i> Draft
                </div>
              </label>
              <label class="flex-1">
                <input type="radio" name="status" value="published" class="peer hidden"
                       {{ old('status') === 'published' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500
                            cursor-pointer transition peer-checked:bg-green-700 peer-checked:text-white peer-checked:border-green-700">
                  <i class="ti ti-world"></i> Published
                </div>
              </label>
            </div>
            @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
        </div>

      </div>
    </div>

    {{-- TOMBOL --}}
    <div class="flex flex-col sm:flex-row gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-green-700 hover:bg-green-800 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow order-1">
        Simpan Event
      </button>
      <a href="{{ route('admin.events.index') }}"
         class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                text-gray-600 text-sm font-semibold py-2.5 rounded-xl transition order-2">
        Batal
      </a>
    </div>

  </form>
</div>

<script>
function previewImage(input) {
  const container = document.getElementById('preview-container');
  const img = document.getElementById('preview-img');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      img.src = e.target.result;
      container.classList.remove('hidden');
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function togglePendaftaran(checkbox) {
  const fields = document.getElementById('pendaftaranFields');
  const label = document.getElementById('labelBuka');
  if (checkbox.checked) {
    fields.classList.remove('hidden');
    label.textContent = 'Pendaftaran Dibuka';
  } else {
    fields.classList.add('hidden');
    label.textContent = 'Pendaftaran Ditutup';
  }
}
</script>
@endsection
