{{-- resources/views/admin/events/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Event')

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
      <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Edit Event</h1>
      <p class="text-xs sm:text-sm text-gray-500">Perbarui data event: {{ $event->judul }}</p>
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

  @php
    $selectedGaleriIds = old('galeri_ids', $event->galeris->pluck('id')->toArray());
  @endphp

  <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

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
            <input type="text" name="judul" value="{{ old('judul', $event->judul) }}"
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
                             @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $event->deskripsi) }}</textarea>
            @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
              Lokasi <span class="text-red-500">*</span>
            </label>
            <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}"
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
              <input type="date" name="tanggal_mulai"
                     value="{{ old('tanggal_mulai', $event->tanggal_mulai->format('Y-m-d')) }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('tanggal_mulai') border-red-400 @enderror">
              @error('tanggal_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Tanggal Selesai <span class="font-normal text-gray-400">(opsional)</span>
              </label>
              <input type="date" name="tanggal_selesai"
                     value="{{ old('tanggal_selesai', $event->tanggal_selesai?->format('Y-m-d')) }}"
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
              <input type="time" name="waktu_mulai"
                     value="{{ old('waktu_mulai', $event->waktu_mulai ? \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') : '') }}"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('waktu_mulai') border-red-400 @enderror">
              @error('waktu_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">
                Waktu Selesai <span class="font-normal text-gray-400">(opsional)</span>
              </label>
              <input type="time" name="waktu_selesai"
                     value="{{ old('waktu_selesai', $event->waktu_selesai ? \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') : '') }}"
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
                   {{ old('buka_pendaftaran', $event->buka_pendaftaran) ? 'checked' : '' }}
                   onchange="togglePendaftaran(this)"
                   class="w-4 h-4 accent-green-700">
            <div>
              <p class="text-sm font-semibold text-gray-800" id="labelBuka">
                {{ old('buka_pendaftaran', $event->buka_pendaftaran) ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
              </p>
              <p class="text-xs text-gray-500">Aktifkan untuk membuka pendaftaran peserta pada event ini.</p>
            </div>
          </label>

          <div id="pendaftaranFields"
               class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ old('buka_pendaftaran', $event->buka_pendaftaran) ? '' : 'hidden' }}">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Kuota Peserta</label>
              <input type="number" name="kuota" min="1" value="{{ old('kuota', $event->kuota) }}"
                     placeholder="Contoh: 50"
                     class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-green-500
                            @error('kuota') border-red-400 @enderror">
              <p class="text-xs text-gray-400 mt-1">
                Kosongkan jika tidak ada batas kuota.
                @if($event->kuota)
                  <strong class="text-gray-600">Terdaftar: {{ $event->jumlah_pendaftar }}/{{ $event->kuota }}</strong>
                @endif
              </p>
              @error('kuota')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Batas Waktu Pendaftaran</label>
              <input type="datetime-local" name="batas_daftar"
                     value="{{ old('batas_daftar', $event->batas_daftar?->format('Y-m-d\TH:i')) }}"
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
                   {{ old('buka_evaluasi', $event->buka_evaluasi) ? 'checked' : '' }}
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

          @if($event->gambar)
          <div class="mb-3">
            <img src="{{ asset('storage/' . $event->gambar) }}" alt="Gambar saat ini"
                 class="w-full max-h-44 object-cover rounded-xl border border-gray-200">
            <p class="text-xs text-gray-400 mt-1">Gambar saat ini</p>
          </div>
          @endif

          <label class="block border-2 border-dashed border-green-200 rounded-xl p-5 text-center
                        bg-green-50/50 hover:border-green-500 hover:bg-green-50 transition cursor-pointer relative">
            <input type="file" name="gambar" accept="image/*"
                   class="absolute inset-0 opacity-0 cursor-pointer"
                   onchange="previewImage(this)">
            <p class="text-xs text-gray-600">
              <strong class="text-green-800">Ganti gambar</strong> — klik atau seret file baru
            </p>
            <p class="text-xs text-green-300 mt-1">Opsional, JPG/PNG, maks 2MB</p>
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
                       {{ in_array($g->id, $selectedGaleriIds) ? 'checked' : '' }}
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
                <option value="{{ $kat }}" {{ old('kategori', $event->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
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
                       {{ old('status', $event->status) === 'draft' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500
                            cursor-pointer transition peer-checked:bg-green-700 peer-checked:text-white peer-checked:border-green-700">
                  <i class="ti ti-pencil"></i> Draft
                </div>
              </label>
              <label class="flex-1">
                <input type="radio" name="status" value="published" class="peer hidden"
                       {{ old('status', $event->status) === 'published' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500
                            cursor-pointer transition peer-checked:bg-green-700 peer-checked:text-white peer-checked:border-green-700">
                  <i class="ti ti-world"></i> Published
                </div>
              </label>
            </div>
            @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
        </div>

        {{-- Status Pendaftaran --}}
        @if($event->buka_pendaftaran)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
          <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-3">Status Pendaftaran</p>

          <div class="flex justify-between text-sm mb-2">
            <span class="text-gray-500">Terdaftar</span>
            <strong class="text-gray-800">{{ $event->jumlah_pendaftar }} orang</strong>
          </div>

          @if($event->kuota)
            <div class="flex justify-between text-sm mb-2">
              <span class="text-gray-500">Kuota</span>
              <strong class="text-gray-800">{{ $event->kuota }} orang</strong>
            </div>
            @php
              $persen = $event->kuota > 0 ? min(100, round(($event->jumlah_pendaftar / $event->kuota) * 100)) : 0;
              $barColor = $persen >= 100 ? 'bg-red-500' : ($persen >= 75 ? 'bg-amber-500' : 'bg-green-600');
            @endphp
            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full {{ $barColor }} rounded-full" style="width:{{ $persen }}%"></div>
            </div>
            <p class="text-xs text-gray-400 text-right mt-1">{{ $persen }}% terisi</p>
          @endif

          <div class="mt-3">
            @if($event->is_kuota_penuh)
              <span class="block text-center py-1.5 rounded-xl text-xs font-semibold bg-red-100 text-red-600">Kuota Penuh</span>
            @elseif($event->is_pendaftaran_buka)
              <span class="block text-center py-1.5 rounded-xl text-xs font-semibold bg-green-100 text-green-700">Pendaftaran Aktif</span>
            @else
              <span class="block text-center py-1.5 rounded-xl text-xs font-semibold bg-gray-100 text-gray-600">Pendaftaran Ditutup</span>
            @endif
          </div>
        </div>
        @endif

      </div>
    </div>

    {{-- TOMBOL --}}
    <div class="flex flex-col sm:flex-row gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow order-1">
        Simpan Perubahan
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
