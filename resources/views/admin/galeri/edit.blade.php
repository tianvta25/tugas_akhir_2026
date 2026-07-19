{{-- resources/views/admin/galeri/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Galeri')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.galeri.index') }}"
         class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </a>
      <div>
        <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Detail Galeri</h1>
        <p class="text-xs sm:text-sm text-gray-500">{{ $galeri->nama_album }}</p>
      </div>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('admin.galeri.edit', $galeri) }}"
         class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-blue-100 hover:bg-blue-200
                text-blue-600 text-sm font-semibold px-4 py-2 rounded-xl transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                   -9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit
      </a>
      <form method="POST" action="{{ route('admin.galeri.destroy', $galeri) }}"
            class="flex-1 sm:flex-none"
            onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
        @csrf @method('DELETE')
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 bg-red-100 hover:bg-red-200
                       text-red-600 text-sm font-semibold px-4 py-2 rounded-xl transition">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858
                     L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0
                     00-1 1v3M4 7h16"/>
          </svg>
          Hapus
        </button>
      </form>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- Foto utama --}}
    @if($galeri->foto)
      <img src="{{ Storage::url($galeri->foto) }}"
           alt="{{ $galeri->nama_album }}" class="w-full max-h-80 object-cover">
    @else
      <div class="w-full h-56 bg-green-50 flex items-center justify-center">
        <svg class="w-14 h-14 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.3"/>
          <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.3"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M21 15l-5-5-9 9"/>
        </svg>
      </div>
    @endif

    <div class="p-4 sm:p-6">

      {{-- Badge --}}
      <div class="flex flex-wrap items-center gap-2 mb-2.5">
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
          {{ ucfirst($galeri->kategori) }}
        </span>
        @if($galeri->is_cover)
          <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-200 text-green-800">
            ★ Cover Utama
          </span>
        @endif
        @if(isset($galeri->status))
          <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                       {{ $galeri->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
            {{ $galeri->status === 'published' ? '● Published' : '○ Draft' }}
          </span>
        @endif
      </div>

      <h1 class="text-xl font-bold text-gray-800 mb-1">{{ $galeri->nama_album }}</h1>
      <p class="text-sm text-gray-500 mb-5">📅 {{ $galeri->tanggal_kegiatan->translatedFormat('d F Y') }}</p>

      <hr class="border-gray-100 my-4">

      {{-- Info grid --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Kategori</p>
          <p class="text-sm text-gray-800 font-medium">{{ ucfirst($galeri->kategori) }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Tanggal Kegiatan</p>
          <p class="text-sm text-gray-800 font-medium">{{ $galeri->tanggal_kegiatan->format('d M Y') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Status Publikasi</p>
          <p class="text-sm text-gray-800 font-medium">
            @if(isset($galeri->status))
              {{ $galeri->status === 'published' ? '✅ Published' : '📝 Draft' }}
            @else
              &mdash;
            @endif
          </p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Status Cover</p>
          <p class="text-sm text-gray-800 font-medium">{{ $galeri->is_cover ? '✅ Ya' : '&mdash;' }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Ditambahkan oleh</p>
          <p class="text-sm text-gray-800 font-medium">{{ $galeri->user?->name ?? '&mdash;' }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Jumlah Foto</p>
          <p class="text-sm text-gray-800 font-medium">{{ $galeri->fotos->count() + 1 }} foto</p>
        </div>
      </div>

      {{-- Deskripsi --}}
      @if($galeri->deskripsi)
      <hr class="border-gray-100 my-4">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-1.5">Deskripsi</p>
      <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ $galeri->deskripsi }}</p>
      @endif

      {{-- Foto tambahan --}}
      @if($galeri->fotos->count())
      <hr class="border-gray-100 my-4">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
        Foto Tambahan ({{ $galeri->fotos->count() }})
      </p>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
        @foreach($galeri->fotos->sortBy('urutan') as $foto)
          <img src="{{ Storage::url($foto->foto) }}" alt="Foto {{ $loop->iteration }}"
               class="w-full h-28 object-cover rounded-xl border border-gray-100">
        @endforeach
      </div>
      @endif

      {{-- Thumbnail --}}
      @if($galeri->thumbnail)
      <hr class="border-gray-100 my-4">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">Thumbnail</p>
      <img src="{{ Storage::url($galeri->thumbnail) }}"
           alt="Thumbnail {{ $galeri->nama_album }}" class="max-w-[180px] rounded-xl border border-gray-100">
      @endif

    </div>

    {{-- Footer --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-4 sm:px-6 py-4 bg-gray-50 border-t border-gray-100">
      <p class="text-xs text-gray-400">
        Ditambahkan {{ $galeri->created_at->diffForHumans() }} &middot;
        Diperbarui {{ $galeri->updated_at->diffForHumans() }}
      </p>
      <a href="{{ route('admin.galeri.index') }}"
         class="text-sm font-semibold text-green-700 hover:underline">
        &larr; Kembali ke Daftar
      </a>
    </div>

  </div>
</div>
@endsection
