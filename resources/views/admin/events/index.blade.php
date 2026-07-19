{{-- resources/views/admin/events/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manajemen Events')

@section('content')
<div class="p-4 sm:p-6">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Manajemen Events</h1>
      <p class="text-sm text-gray-500 mt-1">Kelola kegiatan dan pendaftaran Zwageri Generation</p>
    </div>
    <a href="{{ route('admin.events.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800
              text-white text-sm font-semibold px-4 py-2.5 sm:py-2 rounded-xl
              transition-all shadow w-full sm:w-auto">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Event
    </a>
  </div>

  {{-- ALERT --}}
  @if(session('success'))
  <div class="flex items-center gap-3 bg-green-50 border border-green-200
              text-green-800 text-sm px-4 py-3 rounded-xl mb-5">
    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
      <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1
               0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414
               1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
    </svg>
    {{ session('success') }}
  </div>
  @endif

  {{-- STAT CARDS --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Events</p>
      <p class="text-3xl font-bold text-green-700">{{ \App\Models\Event::count() }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Published</p>
      <p class="text-3xl font-bold text-green-700">
        {{ \App\Models\Event::where('status','published')->count() }}
      </p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Bulan Ini</p>
      <p class="text-3xl font-bold text-amber-500">
        {{ \App\Models\Event::whereMonth('created_at', now()->month)->count() }}
      </p>
    </div>
  </div>

  {{-- FILTER --}}
  <form method="GET" action="{{ route('admin.events.index') }}"
        class="flex flex-col sm:flex-row gap-3 mb-5">
    <input type="text" name="search" placeholder="Cari judul event..." value="{{ request('search') }}"
           class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                  focus:outline-none focus:ring-2 focus:ring-green-500">
    <select name="kategori"
            class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                   focus:outline-none focus:ring-2 focus:ring-green-500">
      <option value="">Semua Kategori</option>
      <option value="Konservasi"  {{ request('kategori') == 'Konservasi'  ? 'selected' : '' }}>Konservasi</option>
      <option value="Edukasi"     {{ request('kategori') == 'Edukasi'     ? 'selected' : '' }}>Edukasi</option>
      <option value="Kreativitas" {{ request('kategori') == 'Kreativitas' ? 'selected' : '' }}>Kreativitas</option>
      <option value="Lainnya"     {{ request('kategori') == 'Lainnya'     ? 'selected' : '' }}>Lainnya</option>
    </select>
    <select name="status"
            class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                   focus:outline-none focus:ring-2 focus:ring-green-500">
      <option value="">Semua Status</option>
      <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
      <option value="draft"     {{ request('status') == 'draft'     ? 'selected' : '' }}>Draft</option>
    </select>
    <div class="flex gap-2">
      <button type="submit"
              class="flex-1 sm:flex-none bg-green-700 hover:bg-green-800 text-white text-sm
                     font-semibold px-4 py-2.5 rounded-xl transition shadow">
        Filter
      </button>
      @if(request('search') || request('kategori') || request('status'))
        <a href="{{ route('admin.events.index') }}"
           class="flex-1 sm:flex-none text-center bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm
                  font-semibold px-4 py-2.5 rounded-xl transition">
          Reset
        </a>
      @endif
    </div>
  </form>

  {{-- TABEL --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-green-700 text-white text-left">
            <th class="px-4 py-3 font-semibold w-10">#</th>
            <th class="px-4 py-3 font-semibold">Judul</th>
            <th class="px-4 py-3 font-semibold">Kategori</th>
            <th class="px-4 py-3 font-semibold">Tanggal</th>
            <th class="px-4 py-3 font-semibold">Status</th>
            <th class="px-4 py-3 font-semibold">Pendaftaran</th>
            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($events as $event)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-4 py-3 text-gray-400">
              {{ ($events->currentPage()-1) * $events->perPage() + $loop->iteration }}
            </td>
            <td class="px-4 py-3">
              <div class="font-medium text-gray-800 max-w-[220px]">{{ $event->judul }}</div>
              <div class="text-xs text-gray-400 mt-0.5">
                <i class="ti ti-map-pin text-[10px]"></i> {{ $event->lokasi }}
              </div>
            </td>
            <td class="px-4 py-3">
              @php
                $catColor = [
                    'Konservasi'  => 'bg-green-100 text-green-700',
                    'Edukasi'     => 'bg-blue-100 text-blue-700',
                    'Kreativitas' => 'bg-amber-100 text-amber-700',
                    'Lainnya'     => 'bg-gray-100 text-gray-600',
                ][$event->kategori] ?? 'bg-gray-100 text-gray-600';
              @endphp
              <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $catColor }}">{{ $event->kategori }}</span>
            </td>
            <td class="px-4 py-3 text-gray-600 text-xs">
              {{ $event->tanggal_mulai->format('d M Y') }}
              @if($event->tanggal_selesai && $event->tanggal_selesai != $event->tanggal_mulai)
                <br><span class="text-gray-400">s/d {{ $event->tanggal_selesai->format('d M Y') }}</span>
              @endif
            </td>
            <td class="px-4 py-3">
              @if($event->status === 'published')
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Published
                </span>
              @else
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                  <span class="w-1.5 h-1.5 rounded-full border border-gray-400"></span> Draft
                </span>
              @endif
              @if($event->is_expired)
                <span class="block mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-700 w-fit">Selesai</span>
              @endif
            </td>
            <td class="px-4 py-3">
              @if(!$event->buka_pendaftaran)
                <span class="text-gray-300 text-xs">&mdash;</span>
              @elseif($event->is_kuota_penuh)
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">Kuota Penuh</span>
              @elseif($event->is_pendaftaran_buka)
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Dibuka</span>
              @else
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Ditutup</span>
              @endif
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-2">

                <a href="{{ route('admin.events.show', $event) }}"
                   title="Lihat Detail"
                   class="p-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542
                             7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </a>

                <a href="{{ route('admin.events.edit', $event) }}"
                   title="Edit"
                   class="p-1.5 rounded-lg bg-blue-100 hover:bg-blue-200 text-blue-600 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                             -9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </a>

                <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Hapus event ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" title="Hapus"
                          class="p-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-600 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858
                               L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0
                               00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </form>

              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="px-4 py-12 text-center text-gray-400">
              <div class="flex flex-col items-center gap-3">
                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.5"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9h18M8 3v3m8-3v3"/>
                </svg>
                <p class="text-sm">Belum ada event.</p>
                <a href="{{ route('admin.events.create') }}"
                   class="text-green-700 text-sm font-semibold hover:underline">
                  + Tambah sekarang
                </a>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- PAGINATION --}}
    @if($events->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">
      {{ $events->withQueryString()->links('vendor.pagination.custom') }}
    </div>
    @endif
  </div>

</div>
@endsection
