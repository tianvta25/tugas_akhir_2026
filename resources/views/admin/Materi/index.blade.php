@extends('layouts.admin')

@section('title', 'Materi Edukasi')

@section('content')
<div class="p-4 sm:p-6">

  {{-- HEADER --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Materi Edukasi</h1>
      <p class="text-sm text-gray-500 mt-1">Kelola konten materi edukasi Zwageri Generation</p>
    </div>
    <a href="{{ route('admin.materi.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800
              text-white text-sm font-semibold px-4 py-2.5 sm:py-2 rounded-xl
              transition-all shadow w-full sm:w-auto">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Materi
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

  {{-- STAT CARDS --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Materi</p>
      <p class="text-3xl font-bold text-green-700">{{ $total }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Published</p>
      <p class="text-3xl font-bold text-green-700">
        {{ \App\Models\MateriEdukasi::where('status','published')->count() }}
      </p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Draft</p>
      <p class="text-3xl font-bold text-amber-500">
        {{ \App\Models\MateriEdukasi::where('status','draft')->count() }}
      </p>
    </div>
  </div>

  {{-- TABEL --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-green-700 text-white text-left">
            <th class="px-4 py-3 font-semibold w-10">#</th>
            <th class="px-4 py-3 font-semibold">Judul</th>
            <th class="px-4 py-3 font-semibold">Kategori</th>
            <th class="px-4 py-3 font-semibold">Tingkat</th>
            <th class="px-4 py-3 font-semibold">Status</th>
            <th class="px-4 py-3 font-semibold text-center">Views</th>
            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($materi as $item)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-4 py-3 text-gray-400">
              {{ ($materi->currentPage()-1) * $materi->perPage() + $loop->iteration }}
            </td>
            <td class="px-4 py-3">
              <div class="font-medium text-gray-800 max-w-xs">{{ $item->judul }}</div>
              @if($item->deskripsi)
              <div class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">
                {{ $item->deskripsi }}
              </div>
              @endif
            </td>
            <td class="px-4 py-3">
              @if($item->kategori)
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                  {{ $item->kategori }}
                </span>
              @else
                <span class="text-gray-300 text-xs">&mdash;</span>
              @endif
            </td>
            <td class="px-4 py-3">
              @if($item->tingkat)
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                  {{ $item->tingkat }}
                </span>
              @else
                <span class="text-gray-300 text-xs">&mdash;</span>
              @endif
            </td>
            <td class="px-4 py-3">
              @if($item->status === 'published')
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Published
                </span>
              @else
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                  <span class="w-1.5 h-1.5 rounded-full border border-gray-400"></span> Draft
                </span>
              @endif
            </td>
            <td class="px-4 py-3 text-center text-gray-600">{{ number_format($item->views) }}</td>
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-2">

                {{-- Detail --}}
                <a href="{{ route('admin.materi.show', $item) }}"
                   title="Lihat Detail"
                   class="p-1.5 rounded-lg bg-gray-100 hover:bg-gray-200
                          text-gray-600 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                       stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 12a3 3 0 11-6 0
                          3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M2.458 12C3.732 7.943
                          7.523 5 12 5c4.478 0 8.268 2.943 9.542
                          7-1.274 4.057-5.064 7-9.542 7-4.477
                          0-8.268-2.943-9.542-7z"/>
                  </svg>
                </a>

                {{-- Edit --}}
                <a href="{{ route('admin.materi.edit', $item) }}"
                   title="Edit"
                   class="p-1.5 rounded-lg bg-blue-100 hover:bg-blue-200
                          text-blue-600 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                       stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M11 5H6a2 2 0 00-2
                          2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414
                          -9.414a2 2 0 112.828 2.828L11.828
                          15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </a>

                {{-- Hapus --}}
                <form action="{{ route('admin.materi.destroy', $item) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus materi ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          title="Hapus"
                          class="p-1.5 rounded-lg bg-red-100 hover:bg-red-200
                                 text-red-600 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M19 7l-.867 12.142A2
                            2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858
                            L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                            00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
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
                <svg class="w-12 h-12 text-gray-300" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.5" d="M12 6.253v13m0-13C10.832
                        5.477 9.246 5 7.5 5S4.168 5.477 3
                        6.253v13C4.168 18.477 5.754 18 7.5
                        18s3.332.477 4.5 1.253m0-13C13.168 5.477
                        14.754 5 16.5 5c1.746 0 3.332.477 4.5
                        1.253v13C19.832 18.477 18.246 18 16.5
                        18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="text-sm">Belum ada materi edukasi.</p>
                <a href="{{ route('admin.materi.create') }}"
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
    @if($materi->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">
      {{ $materi->links('vendor.pagination.custom') }}
    </div>
    @endif
  </div>

</div>
@endsection
