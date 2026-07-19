{{-- resources/views/admin/prestasi/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manajemen Prestasi')

@section('content')
<div class="p-6">

  {{-- HEADER --}}
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Prestasi</h1>
      <p class="text-sm text-gray-500 mt-1">Kelola data prestasi Zwageri Generation</p>
    </div>
    <a href="{{ route('admin.prestasi.create') }}"
       class="inline-flex items-center gap-2 bg-green-700 hover:bg-green-800
              text-white text-sm font-semibold px-4 py-2 rounded-xl
              transition-all shadow">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Prestasi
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

  {{-- STAT CARD --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Prestasi</p>
      <p class="text-3xl font-bold text-green-700">{{ $total }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Tahun Terbaru</p>
      <p class="text-3xl font-bold text-green-700">
        {{ \App\Models\Prestasi::max('tahun') ?? '-' }}
      </p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Juara 1</p>
      <p class="text-3xl font-bold text-yellow-500">
        {{ \App\Models\Prestasi::where('peringkat', 'like', '%Juara 1%')->count() }}
      </p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
      <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Tingkat Provinsi+</p>
      <p class="text-3xl font-bold text-blue-600">
        {{ \App\Models\Prestasi::whereIn('tingkat', ['provinsi','nasional','internasional'])->count() }}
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
            <th class="px-4 py-3 font-semibold">Foto</th>
            <th class="px-4 py-3 font-semibold">Nama Prestasi</th>
            <th class="px-4 py-3 font-semibold">Peringkat</th>
            <th class="px-4 py-3 font-semibold">Tingkat</th>
            <th class="px-4 py-3 font-semibold">Penyelenggara</th>
            <th class="px-4 py-3 font-semibold text-center">Tahun</th>
            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($prestasi as $item)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-4 py-3 text-gray-400">
              {{ ($prestasi->currentPage()-1) * $prestasi->perPage() + $loop->iteration }}
            </td>
            <td class="px-4 py-3">
              @if($item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}"
                     class="w-12 h-12 object-cover rounded-lg border">
              @else
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center
                            justify-center text-gray-300">
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2
                             2 0 012.828 0L20 14M4 16V8a2 2 0 012-2h12a2 2 0 012
                             2v8a2 2 0 01-2 2H6a2 2 0 01-2-2zM12 9a1 1 0 11-2 0 1 1 0 012 0z"/>
                  </svg>
                </div>
              @endif
            </td>
            <td class="px-4 py-3 font-medium text-gray-800 max-w-xs">
              {{ $item->nama_prestasi }}
            </td>
            <td class="px-4 py-3">
              @php
                $color = str_contains($item->peringkat, '1') ? 'bg-yellow-100 text-yellow-800'
                       : (str_contains($item->peringkat, '2') ? 'bg-gray-100 text-gray-700'
                       : (str_contains($item->peringkat, '3') ? 'bg-orange-100 text-orange-700'
                       : 'bg-green-100 text-green-700'));
              @endphp
              <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $color }}">
                {{ $item->peringkat }}
              </span>
            </td>
            <td class="px-4 py-3">
              @php
                $tc = match($item->tingkat) {
                  'provinsi'      => 'bg-blue-100 text-blue-700',
                  'nasional'      => 'bg-purple-100 text-purple-700',
                  'internasional' => 'bg-red-100 text-red-700',
                  'kabupaten'     => 'bg-green-100 text-green-700',
                  default         => 'bg-gray-100 text-gray-600',
                };
              @endphp
              <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $tc }}">
                {{ ucfirst($item->tingkat) }}
              </span>
            </td>
            <td class="px-4 py-3 text-gray-600 max-w-xs truncate">
              {{ $item->penyelenggara }}
            </td>
            <td class="px-4 py-3 text-center font-semibold text-gray-700">
              {{ $item->tahun }}
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-2">

                {{-- Detail --}}
                <a href="{{ route('admin.prestasi.show', $item) }}"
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
                <a href="{{ route('admin.prestasi.edit', $item) }}"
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
                <form action="{{ route('admin.prestasi.destroy', $item) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus prestasi ini?')">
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
            <td colspan="8" class="px-4 py-12 text-center text-gray-400">
              <div class="flex flex-col items-center gap-3">
                <svg class="w-12 h-12 text-gray-300" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor"
                     style="width: 48px; height: 48px;">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9
                        9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm">Belum ada data prestasi.</p>
                <a href="{{ route('admin.prestasi.create') }}"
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
    @if($prestasi->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">
      {{ $prestasi->links() }}
    </div>
    @endif
  </div>

</div>
@endsection
