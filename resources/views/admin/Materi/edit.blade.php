@extends('layouts.admin')

@section('title', 'Edit Materi Edukasi')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.materi.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Edit Materi Edukasi</h1>
      <p class="text-xs sm:text-sm text-gray-500">Perbarui data materi: {{ $materi->judul }}</p>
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

  {{-- FORM --}}
  <form action="{{ route('admin.materi.update', $materi) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- INFORMASI MATERI --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-book"></i> Informasi Materi
      </p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Judul Materi <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="judul"
               value="{{ old('judul', $materi->judul) }}"
               placeholder="Judul materi edukasi"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('judul') border-red-400 @enderror">
        @error('judul')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
        <textarea name="deskripsi"
                  rows="2"
                  placeholder="Ringkasan singkat materi..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        @error('deskripsi')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
          <select name="kategori"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500
                         @error('kategori') border-red-400 @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach(['Konservasi','Lingkungan','Satwa Liar','Hutan','Edukasi Alam','Lainnya'] as $kat)
              <option value="{{ $kat }}"
                {{ old('kategori', $materi->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
          </select>
          @error('kategori')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Tingkat</label>
          <select name="tingkat"
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500
                         @error('tingkat') border-red-400 @enderror">
            <option value="">-- Pilih Tingkat --</option>
            @foreach(['SD','SMP','SMA','Umum','Semua Tingkat'] as $tkt)
              <option value="{{ $tkt }}"
                {{ old('tingkat', $materi->tingkat) == $tkt ? 'selected' : '' }}>{{ $tkt }}</option>
            @endforeach
          </select>
          @error('tingkat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Status <span class="text-red-500">*</span>
        </label>
        <select name="status"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="draft"     {{ old('status', $materi->status) == 'draft'     ? 'selected' : '' }}>Draft</option>
          <option value="published" {{ old('status', $materi->status) == 'published' ? 'selected' : '' }}>Published</option>
        </select>
        @error('status')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- KONTEN --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-align-left"></i> Konten Materi
      </p>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Konten Lengkap</label>
        <textarea name="konten"
                  rows="10"
                  placeholder="Tulis konten materi di sini..."
                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('konten', $materi->konten) }}</textarea>
        @error('konten')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- MEDIA --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 space-y-5 mb-5">
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest">
        <i class="ti ti-photo"></i> Media &amp; File
      </p>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Thumbnail</label>
        @if($materi->thumbnail)
        <div class="flex items-center gap-3 mb-2 flex-wrap">
          <img src="{{ asset('uploads/materi/thumbnail/'.$materi->thumbnail) }}"
               class="w-16 h-16 object-cover rounded-xl border border-gray-200 flex-shrink-0">
          <span class="text-xs text-gray-500">Thumbnail saat ini. Upload baru untuk mengganti.</span>
        </div>
        @endif
        <input type="file"
               name="thumbnail"
               accept="image/*"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('thumbnail') border-red-400 @enderror">
        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maks 2MB.</p>
        @error('thumbnail')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">File Materi</label>
        @if($materi->file_materi)
        <div class="flex items-center gap-2 bg-green-50 rounded-xl px-4 py-2.5 mb-2 flex-wrap">
          <i class="ti ti-file text-green-700"></i>
          <span class="text-xs text-gray-700 break-all">{{ $materi->file_materi }}</span>
          <a href="{{ asset('uploads/materi/files/'.$materi->file_materi) }}"
             target="_blank" class="ml-auto text-xs text-green-700 font-semibold hover:underline">
            Lihat File
          </a>
        </div>
        @endif
        <input type="file"
               name="file_materi"
               accept=".pdf,.doc,.docx,.ppt,.pptx"
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('file_materi') border-red-400 @enderror">
        <p class="text-xs text-gray-400 mt-1">Format: PDF, DOC, DOCX, PPT, PPTX. Maks 10MB.</p>
        @error('file_materi')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
          Link Video <span class="font-normal text-gray-400">(opsional)</span>
        </label>
        @if($materi->link_video)
        <div class="flex items-center gap-2 bg-green-50 rounded-xl px-4 py-2.5 mb-2">
          <i class="ti ti-video text-green-700"></i>
          <span class="text-xs text-gray-700 truncate">{{ $materi->link_video }}</span>
        </div>
        @endif
        <input type="url"
               name="link_video"
               value="{{ old('link_video', $materi->link_video) }}"
               placeholder="https://youtube.com/watch?v=... atau https://drive.google.com/file/d/..."
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-green-500
                      @error('link_video') border-red-400 @enderror">
        <p class="text-xs text-gray-400 mt-1">
          Tempel link YouTube atau Google Drive (pastikan share Drive diatur "Anyone with the link").
        </p>
        @error('link_video')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    {{-- TOMBOL --}}
    <div class="flex flex-col sm:flex-row gap-3 mt-5">
      <button type="submit"
              class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm
                     font-semibold py-2.5 rounded-xl transition shadow order-1">
        Simpan Perubahan
      </button>
      <a href="{{ route('admin.materi.index') }}"
         class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                text-gray-600 text-sm font-semibold py-2.5 rounded-xl transition order-2">
        Batal
      </a>
    </div>

  </form>
</div>
@endsection
