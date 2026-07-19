{{-- resources/views/admin/events/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Event')

@section('content')
<div class="p-4 sm:p-6 max-w-3xl mx-auto">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.events.index') }}"
         class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition flex-shrink-0">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </a>
      <div>
        <h1 class="text-lg sm:text-2xl font-bold text-gray-800">Detail Event</h1>
        <p class="text-xs sm:text-sm text-gray-500">{{ $event->judul }}</p>
      </div>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('admin.events.edit', $event) }}"
         class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-blue-100 hover:bg-blue-200
                text-blue-600 text-sm font-semibold px-4 py-2 rounded-xl transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                   -9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit
      </a>
      <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
            class="flex-1 sm:flex-none"
            onsubmit="return confirm('Yakin ingin menghapus event ini?')">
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

  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">

    {{-- Gambar utama --}}
    @if($event->gambar)
      <img src="{{ asset('storage/' . $event->gambar) }}"
           alt="{{ $event->judul }}" class="w-full max-h-80 object-cover">
    @else
      <div class="w-full h-56 bg-green-50 flex items-center justify-center">
        <i class="ti ti-calendar-event text-5xl text-green-200"></i>
      </div>
    @endif

    <div class="p-4 sm:p-6">

      {{-- Badges --}}
      <div class="flex flex-wrap items-center gap-2 mb-2.5">
        @php
          $badgeClass = [
              'Konservasi'  => 'bg-green-100 text-green-800',
              'Edukasi'     => 'bg-blue-100 text-blue-800',
              'Kreativitas' => 'bg-amber-100 text-amber-800',
              'Lainnya'     => 'bg-gray-100 text-gray-600',
          ][$event->kategori] ?? 'bg-gray-100 text-gray-600';
        @endphp
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $event->kategori }}</span>
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                     {{ $event->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
          {{ $event->status === 'published' ? '● Published' : '○ Draft' }}
        </span>
        @if($event->is_expired)
          <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">✓ Selesai</span>
        @else
          <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">◷ Akan Datang</span>
        @endif
      </div>

      <h1 class="text-xl font-bold text-gray-800 mb-1">{{ $event->judul }}</h1>
      <p class="text-sm text-gray-500 mb-5"><i class="ti ti-map-pin"></i> {{ $event->lokasi }}</p>

      <hr class="border-gray-100 my-4">

      {{-- Info Grid --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Kategori</p>
          <p class="text-sm text-gray-800 font-medium">{{ $event->kategori }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Status</p>
          <p class="text-sm text-gray-800 font-medium">{{ ucfirst($event->status) }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Tanggal Mulai</p>
          <p class="text-sm text-gray-800 font-medium">{{ $event->tanggal_mulai->format('d M Y') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Tanggal Selesai</p>
          <p class="text-sm text-gray-800 font-medium">
            {{ $event->tanggal_selesai ? $event->tanggal_selesai->format('d M Y') : '&mdash;' }}
          </p>
        </div>
        @if($event->waktu_mulai)
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Waktu Mulai</p>
          <p class="text-sm text-gray-800 font-medium">{{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Waktu Selesai</p>
          <p class="text-sm text-gray-800 font-medium">
            {{ $event->waktu_selesai ? \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') : '&mdash;' }}
          </p>
        </div>
        @endif
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Dibuat</p>
          <p class="text-sm text-gray-800 font-medium">{{ $event->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3">
          <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Diperbarui</p>
          <p class="text-sm text-gray-800 font-medium">{{ $event->updated_at->format('d M Y, H:i') }}</p>
        </div>
      </div>

      <hr class="border-gray-100 my-4">

      {{-- Deskripsi --}}
      <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-1.5">Deskripsi Event</p>
      <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ $event->deskripsi }}</p>

    </div>

    {{-- Footer --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-4 sm:px-6 py-4 bg-gray-50 border-t border-gray-100">
      <p class="text-xs text-gray-400">Slug: <strong class="text-gray-500">{{ $event->slug }}</strong></p>
      <div class="flex gap-2">
        @if($event->status === 'published')
          <a href="{{ route('events.show', $event->slug) }}" target="_blank"
             class="text-sm font-semibold text-green-700 hover:underline">
            Lihat Publik &rarr;
          </a>
        @endif
      </div>
    </div>
  </div>

  {{-- STATUS PENDAFTARAN --}}
  @if($event->buka_pendaftaran)
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6 mb-5">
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

    @if($event->batas_daftar)
    <p class="text-xs text-gray-400 mt-2">Batas daftar: {{ $event->batas_daftar->format('d M Y, H:i') }}</p>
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

  {{-- GALERI TERKAIT --}}
  @if($event->galeris->count())
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
    <p class="text-xs font-bold text-green-700 uppercase tracking-widest mb-3">
      Galeri Kegiatan Terkait ({{ $event->galeris->count() }})
    </p>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
      @foreach($event->galeris as $g)
      <a href="{{ route('admin.galeri.show', $g) }}" class="block group">
        <div class="rounded-xl overflow-hidden border border-gray-100 mb-1">
          @if($g->foto)
            <img src="{{ Storage::url($g->foto) }}" class="w-full h-24 object-cover group-hover:scale-105 transition">
          @else
            <div class="w-full h-24 bg-green-50 flex items-center justify-center">
              <i class="ti ti-photo text-2xl text-green-200"></i>
            </div>
          @endif
        </div>
        <p class="text-xs font-semibold text-gray-700 truncate">{{ $g->nama_album }}</p>
      </a>
      @endforeach
    </div>
  </div>
  @endif

</div>
@endsection
