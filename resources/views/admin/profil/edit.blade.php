@extends('layouts.admin')

@section('title', $profil->exists ? 'Edit Profil Komunitas' : 'Isi Profil Komunitas')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.profil.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-lg sm:text-2xl font-bold text-gray-800">
        {{ $profil->exists ? 'Edit Profil' : 'Isi Profil Komunitas' }}
      </h1>
      <p class="text-xs sm:text-sm text-gray-500">
        {{ $profil->exists ? 'Perbarui informasi komunitas' : 'Lengkapi data komunitas untuk pertama kali' }}
      </p>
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
      <p class="font-semibold mb-1">Terdapat kesalahan input:</p>
      <ul class="list-disc pl-4 space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  </div>
  @endif

  {{-- FORM --}}
  <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- IDENTITAS KOMUNITAS --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-building-community"></i> Identitas Komunitas
      </p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Nama Komunitas <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="nama_komunitas"
               value="{{ old('nama_komunitas', $profil->nama_komunitas) }}"
               placeholder="Contoh: Zwageri Generation"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('nama_komunitas') border-red-400 @enderror">
        @error('nama_komunitas')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Logo Komunitas</label>

        @if($profil->logo)
        <div class="flex items-center gap-3 mb-2 flex-wrap">
          <img src="{{ asset('uploads/logo/'.$profil->logo) }}" alt="Logo"
               class="w-14 h-14 object-cover rounded-xl border border-gray-200 flex-shrink-0">
          <span class="text-xs text-gray-500">Logo saat ini. Upload baru untuk mengganti.</span>
        </div>
        @endif

        <input type="file"
               name="logo"
               accept="image/*"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('logo') border-red-400 @enderror">
        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, SVG. Maks 2MB.</p>
        @error('logo')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Wilayah Binaan</label>
        <input type="text"
               name="wilayah_binaan"
               value="{{ old('wilayah_binaan', $profil->wilayah_binaan) }}"
               placeholder="Contoh: Kabupaten Ketapang, Kalimantan Barat"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('wilayah_binaan') border-red-400 @enderror">
        @error('wilayah_binaan')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- KONTAK --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-address-book"></i> Informasi Kontak
      </p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
        <input type="text"
               name="alamat"
               value="{{ old('alamat', $profil->alamat) }}"
               placeholder="Alamat lengkap kantor/sekretariat"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('alamat') border-red-400 @enderror">
        @error('alamat')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon</label>
          <input type="text"
                 name="telepon"
                 value="{{ old('telepon', $profil->telepon) }}"
                 placeholder="+62 ..."
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('telepon') border-red-400 @enderror">
          @error('telepon')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
          <input type="email"
                 name="email"
                 value="{{ old('email', $profil->email) }}"
                 placeholder="email@domain.com"
                 class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                        focus:outline-none focus:ring-2 focus:ring-green-500
                        @error('email') border-red-400 @enderror">
          @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Website</label>
        <input type="url"
               name="website"
               value="{{ old('website', $profil->website) }}"
               placeholder="https://..."
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('website') border-red-400 @enderror">
        @error('website')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- VISI MISI SEJARAH --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-eye"></i> Visi, Misi &amp; Sejarah
      </p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Visi</label>
        <textarea name="visi"
                  rows="3"
                  placeholder="Visi Komunitas..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('visi', $profil->visi) }}</textarea>
        @error('visi')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Misi</label>
        <textarea name="misi"
                  rows="5"
                  placeholder="Misi Komunitas (bisa lebih dari satu baris)..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('misi', $profil->misi) }}</textarea>
        @error('misi')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Sejarah</label>
        <textarea name="sejarah"
                  rows="6"
                  placeholder="Ceritakan sejarah singkat komunitas..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('sejarah', $profil->sejarah) }}</textarea>
        @error('sejarah')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- TOMBOL --}}
    <div class="flex flex-col sm:flex-row gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-green-700 hover:bg-green-800 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow order-1">
        Simpan Profil
      </button>
      <a href="{{ route('admin.profil.index') }}"
         class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                text-gray-600 text-sm font-semibold py-2.5 rounded-xl transition order-2">
        Batal
      </a>
    </div>

  </form>
</div>
@endsection
