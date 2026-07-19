{{-- resources/views/admin/prestasi/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Edit Prestasi')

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
      <h1 class="text-2xl font-bold text-gray-800">Edit Prestasi</h1>
      <p class="text-sm text-gray-500">Perbarui data prestasi</p>
    </div>
  </div>

  {{-- FORM --}}
  <form action="{{ route('admin.prestasi.update', $prestasi) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">

      {{-- Nama Prestasi --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Nama Prestasi <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="nama_prestasi"
               value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}"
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
                 value="{{ old('peringkat', $prestasi->peringkat) }}"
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
            @foreach(['lembaga','kabupaten','provinsi','nasional','internasional'] as $t)
              <option value="{{ $t }}"
                {{ old('tingkat', $prestasi->tingkat) == $t ? 'selected' : '' }}>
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
                 value="{{ old('penyelenggara', $prestasi->penyelenggara) }}"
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
                 value="{{ old('tahun', $prestasi->tahun) }}"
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
        <label class="block text-sm font-semibold text-gray-700 mb-1">Foto</label>

        @if($prestasi->foto)
        <div class="mb-2">
          <img src="{{ asset('storage/'.$prestasi->foto) }}"
               class="w-32 h-32 object-cover rounded-xl border border-gray-200">
        </div>
        @endif

        <input type="file"
               name="foto"
               accept="image/*"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('foto') border-red-400 @enderror">
        <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti foto.</p>
        @error('foto')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Deskripsi --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
        <textarea name="deskripsi"
                  rows="3"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
      </div>

    </div>

    {{-- TOMBOL --}}
    <div class="flex gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow">
        Simpan Perubahan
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
