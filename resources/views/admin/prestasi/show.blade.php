{{-- resources/views/admin/prestasi/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Prestasi')

@section('content')
<div class="p-6 max-w-2xl mx-auto">

  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.prestasi.index') }}"
       class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
      </svg>
    </a>
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Detail Prestasi</h1>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">

    @if($prestasi->foto)
    <img src="{{ asset('storage/'.$prestasi->foto) }}" class="w-full max-h-72 object-cover rounded-xl mb-4">
    @endif

    <div>
      <p class="text-xs text-gray-500 uppercase">Nama Prestasi</p>
      <p class="text-lg font-semibold text-gray-800">{{ $prestasi->nama_prestasi }}</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <p class="text-xs text-gray-500 uppercase">Peringkat</p>
        <p class="font-medium text-gray-700">{{ $prestasi->peringkat }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500 uppercase">Tingkat</p>
        <p class="font-medium text-gray-700">{{ ucfirst($prestasi->tingkat) }}</p>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <p class="text-xs text-gray-500 uppercase">Penyelenggara</p>
        <p class="font-medium text-gray-700">{{ $prestasi->penyelenggara }}</p>
      </div>
      <div>
        <p class="text-xs text-gray-500 uppercase">Tahun</p>
        <p class="font-medium text-gray-700">{{ $prestasi->tahun }}</p>
      </div>
    </div>

    <div>
      <p class="text-xs text-gray-500 uppercase">Deskripsi</p>
      <p class="text-gray-700">{{ $prestasi->deskripsi ?? '-' }}</p>
    </div>

  </div>
</div>
@endsection
