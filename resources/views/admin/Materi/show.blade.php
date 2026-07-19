@extends('layouts.admin')

@section('title', 'Detail Materi')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.materi.index') }}"
         class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </a>
      <div>
        <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Detail Materi</h1>
        <p class="text-xs sm:text-sm text-gray-500">{{ $materi->judul }}</p>
      </div>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('admin.materi.edit', $materi) }}"
         class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-blue-100 hover:bg-blue-200
                text-blue-600 text-sm font-semibold px-4 py-2 rounded-xl transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                   -9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit
      </a>
      <form action="{{ route('admin.materi.destroy', $materi) }}" method="POST"
            class="flex-1 sm:flex-none"
            onsubmit="return confirm('Hapus materi ini?')">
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

  {{-- INFO CARD --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 mb-5">
    <div class="flex flex-col sm:flex-row gap-4 items-center sm:items-start text-center sm:text-left">
      {{-- Thumbnail --}}
      <div class="w-24 h-24 rounded-xl overflow-hidden border border-gray-100
                  bg-green-50 flex items-center justify-center flex-shrink-0">
        @if($materi->thumbnail)
          <img src="{{ asset('uploads/materi/thumbnail/'.$materi->thumbnail) }}"
               class="w-full h-full object-cover">
        @else
          <i class="ti ti-photo text-3xl text-green-200"></i>
        @endif
      </div>
      <div class="flex-1">
        <p class="text-lg font-bold text-gray-800 mb-2">{{ $materi->judul }}</p>
        <div class="flex flex-wrap justify-center sm:justify-start gap-1.5 mb-2">
          @if($materi->status === 'published')
            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
              <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Published
            </span>
          @else
            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
              <span class="w-1.5 h-1.5 rounded-full border border-gray-400"></span> Draft
            </span>
          @endif
          @if($materi->kategori)
            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">{{ $materi->kategori }}</span>
          @endif
          @if($materi->tingkat)
            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">{{ $materi->tingkat }}</span>
          @endif
        </div>
        <div class="flex items-center justify-center sm:justify-start gap-4 text-xs text-gray-400">
          <span><i class="ti ti-eye"></i> {{ number_format($materi->views) }} views</span>
          <span><i class="ti ti-calendar"></i> {{ $materi->created_at->format('d M Y') }}</span>
        </div>
      </div>
    </div>

    @if($materi->deskripsi)
    <div class="mt-4 pt-4 border-t border-gray-100">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-1.5">Deskripsi</p>
      <p class="text-sm text-gray-600 leading-relaxed">{{ $materi->deskripsi }}</p>
    </div>
    @endif
  </div>

  {{-- KONTEN --}}
  @if($materi->konten)
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 mb-5">
    <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
      <i class="ti ti-align-left"></i> Konten Materi
    </p>
    <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $materi->konten }}</div>
  </div>
  @endif

  {{-- FILE --}}
  @if($materi->file_materi)
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 mb-5">
    <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
      <i class="ti ti-file"></i> File Materi
    </p>

    @php
      $ext = strtolower(pathinfo($materi->file_materi, PATHINFO_EXTENSION));
      $isPreviewable = in_array($ext, ['ppt', 'pptx', 'doc', 'docx']);
      $fileUrl = asset('uploads/materi/files/' . $materi->file_materi);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center gap-3 bg-green-50 rounded-xl px-4 py-3 {{ $isPreviewable ? 'mb-4' : '' }}">
      <i class="ti ti-file-text text-2xl text-green-700"></i>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-gray-800 truncate">{{ $materi->file_materi }}</p>
      </div>
      <a href="{{ $fileUrl }}"
         target="_blank"
         class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800
                text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition">
        <i class="ti ti-download"></i> Unduh
      </a>
    </div>

    @if($isPreviewable)
      <div class="rounded-xl overflow-hidden border border-gray-100">
        <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($fileUrl) }}"
                class="w-full border-0" style="height:400px;" loading="lazy"></iframe>
      </div>
      <p class="text-xs text-gray-400 mt-1.5">
        Preview hanya berfungsi jika situs sudah online (bukan localhost).
      </p>
    @endif
  </div>
  @endif

  {{-- VIDEO --}}
  @if($materi->link_video)
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
    <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">
      <i class="ti ti-video"></i> Video Materi
    </p>
    <div class="rounded-xl overflow-hidden border border-gray-100">
      <iframe src="{{ $materi->video_embed_url }}"
              class="w-full border-0" style="height:280px;"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen loading="lazy"></iframe>
    </div>
  </div>
  @endif

</div>
@endsection
