@extends('layouts.admin')

@section('title', 'Profil Komunitas')

@section('content')
<div class="p-4 sm:p-6 max-w-3xl mx-auto">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Profil Komunitas</h1>
      <p class="text-sm text-gray-500 mt-1">Informasi resmi Zwageri Generation &ndash; YIARI Ketapang</p>
    </div>
    <a href="{{ route('admin.profil.edit') }}"
       class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800
              text-white text-sm font-semibold px-4 py-2.5 sm:py-2 rounded-xl
              transition-all shadow w-full sm:w-auto">
      @if($profil)
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                   -9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit Profil
      @else
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4v16m8-8H4"/>
        </svg>
        Isi Profil
      @endif
    </a>
  </div>

  {{-- ALERT --}}
  @if(session('success'))
  <div class="flex items-center gap-3 bg-green-50 border border-green-200
              text-green-800 text-sm px-4 py-3 rounded-xl mb-5">
    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor"
         viewBox="0 0 20 20">
      <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1
               0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414
               1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
    </svg>
    {{ session('success') }}
  </div>
  @endif

  @if(!$profil)
  {{-- EMPTY STATE --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 sm:p-12 text-center">
    <i class="ti ti-building-community block mb-4" style="font-size:48px;color:#c5e6cb;"></i>
    <p class="text-sm font-semibold text-gray-700 mb-1">Profil belum diisi</p>
    <p class="text-xs text-gray-400 mb-5">Tambahkan informasi organisasi agar tampil di halaman publik.</p>
    <a href="{{ route('admin.profil.edit') }}"
       class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800
              text-white text-sm font-semibold px-4 py-2.5 sm:py-2 rounded-xl transition-all shadow w-full sm:w-auto">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 4v16m8-8H4"/>
      </svg>
      Isi Sekarang
    </a>
  </div>

  @else
  {{-- PROFIL CARD --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">

    {{-- Identitas --}}
    <div class="flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left
                gap-3 sm:gap-5 pb-5 border-b border-gray-100">
      <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-gray-100
                  bg-green-50 flex items-center justify-center flex-shrink-0">
        @if($profil->logo)
          <img src="{{ asset('uploads/logo/'.$profil->logo) }}" alt="Logo"
               class="w-full h-full object-cover">
        @else
          <i class="ti ti-building-community text-3xl text-green-200"></i>
        @endif
      </div>
      <div>
        <p class="text-lg font-bold text-gray-800">{{ $profil->nama_komunitas }}</p>
        @if($profil->email)
        <p class="text-xs text-gray-500 mt-1 flex items-center justify-center sm:justify-start gap-1">
          <i class="ti ti-mail text-xs"></i> {{ $profil->email }}
        </p>
        @endif
        @if($profil->website)
        <p class="text-xs text-green-700 mt-0.5">
          <i class="ti ti-world text-xs"></i>
          <a href="{{ $profil->website }}" target="_blank" class="hover:underline">{{ $profil->website }}</a>
        </p>
        @endif
      </div>
    </div>

    {{-- Grid info kontak --}}
    @if($profil->alamat || $profil->telepon || $profil->wilayah_binaan)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      @if($profil->alamat)
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">
          <i class="ti ti-map-pin"></i> Alamat
        </p>
        <p class="text-sm text-gray-700">{{ $profil->alamat }}</p>
      </div>
      @endif
      @if($profil->telepon)
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">
          <i class="ti ti-phone"></i> Telepon
        </p>
        <p class="text-sm text-gray-700">{{ $profil->telepon }}</p>
      </div>
      @endif
      @if($profil->wilayah_binaan)
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">
          <i class="ti ti-map"></i> Wilayah Binaan
        </p>
        <p class="text-sm text-gray-700">{{ $profil->wilayah_binaan }}</p>
      </div>
      @endif
    </div>
    @endif

    {{-- Visi --}}
    @if($profil->visi)
    <div>
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
        <i class="ti ti-eye"></i> Visi
      </p>
      <div class="text-sm text-gray-700 leading-relaxed p-3 bg-green-50
                  border-l-4 border-green-700 rounded-r-lg">
        {{ $profil->visi }}
      </div>
    </div>
    @endif

    {{-- Misi --}}
    @if($profil->misi)
    <div>
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
        <i class="ti ti-target"></i> Misi
      </p>
      <div class="text-sm text-gray-700 leading-relaxed p-3 bg-green-50
                  border-l-4 border-green-700 rounded-r-lg">
        {!! nl2br(e($profil->misi)) !!}
      </div>
    </div>
    @endif

    {{-- Sejarah --}}
    @if($profil->sejarah)
    <div>
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
        <i class="ti ti-history"></i> Sejarah
      </p>
      <div class="text-sm text-gray-700 leading-relaxed">
        {!! nl2br(e($profil->sejarah)) !!}
      </div>
    </div>
    @endif
  </div>

  {{-- TOMBOL HAPUS --}}
  <div class="flex justify-end">
    <form action="{{ route('admin.profil.destroy') }}" method="POST"
          class="w-full sm:w-auto"
          onsubmit="return confirm('Reset semua data profil? Tindakan ini tidak bisa dibatalkan.')">
      @csrf
      @method('DELETE')
      <button type="submit"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-red-100 hover:bg-red-200
                     text-red-600 text-sm font-semibold px-4 py-2.5 sm:py-2 rounded-xl transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858
                   L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0
                   00-1 1v3M4 7h16"/>
        </svg>
        Reset Data Profil
      </button>
    </form>
  </div>
  @endif

</div>
@endsection
