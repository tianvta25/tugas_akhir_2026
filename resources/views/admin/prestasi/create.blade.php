{{-- resources/views/admin/prestasi/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Prestasi')

@section('content')
<div class="p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.prestasi.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Tambah Prestasi</h1>
      <p class="text-sm text-gray-500">Isi data prestasi Zwageri Generation</p>
    </div>
  </div>

  {{-- FORM --}}
  <form action="{{ route('admin.prestasi.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">

      {{-- Nama Prestasi --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Nama Prestasi <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="nama_prestasi"
               value="{{ old('nama_prestasi') }}"
               placeholder="cth: Juara 1 Tari Kreasi Tari Besaeng"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('nama_prestasi') border-red-400 @enderror">
        @error('nama_prestasi')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Peringkat & Tingkat --}}
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Peringkat <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="peringkat"
                 value="{{ old('peringkat') }}"
                 placeholder="cth: Juara 1, Harapan 2"
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('peringkat') border-red-400 @enderror">
          @error('peringkat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Tingkat <span class="text-red-500">*</span>
          </label>
          <select name="tingkat"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500
                         @error('tingkat') border-red-400 @enderror">
            <option value="">-- Pilih Tingkat --</option>
            @foreach(['lembaga','kabupaten','provinsi','nasional','internasional'] as $t)
              <option value="{{ $t }}" {{ old('tingkat') == $t ? 'selected' : '' }}>
                {{ ucfirst($t) }}
              </option>
            @endforeach
          </select>
          @error('tingkat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- Penyelenggara & Tahun --}}
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Penyelenggara <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="penyelenggara"
                 value="{{ old('penyelenggara') }}"
                 placeholder="cth: Festival Lomba Pencak Silat Tanjung Pura"
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('penyelenggara') border-red-400 @enderror">
          @error('penyelenggara')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Tahun <span class="text-red-500">*</span>
          </label>
          <input type="number"
                 name="tahun"
                 value="{{ old('tahun', date('Y')) }}"
                 min="2000"
                 max="{{ date('Y') + 1 }}"
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('tahun') border-red-400 @enderror">
          @error('tahun')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- Foto --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Foto
        </label>
        <input type="file"
               name="foto"
               accept="image/*"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('foto') border-red-400 @enderror">
        @error('foto')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Deskripsi --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Deskripsi
        </label>
        <textarea name="deskripsi"
                  rows="3"
                  placeholder="Ceritakan sedikit tentang prestasi ini..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('deskripsi') }}</textarea>
      </div>

    </div>

    {{-- TOMBOL --}}
    <div class="flex gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-green-700 hover:bg-green-800 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow">
        Simpan Prestasi
      </button>
      <a href="{{ route('admin.prestasi.index') }}"
         class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                text-gray-600 text-sm font-semibold py-2.5 rounded-xl transition">
        Batal
      </a>
    </div>

  </form>
</div>
@endsection
