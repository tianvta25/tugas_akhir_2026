@extends('layouts.admin')

@section('title', 'Evaluasi Kegiatan')

@section('content')

<div class="header-row">
    <div>
        <div class="page-title">Evaluasi Kegiatan</div>
        <div class="page-subtitle">Pilih kegiatan untuk melihat hasil evaluasi dari peserta</div>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Jumlah Evaluasi</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td style="font-weight:600;color:var(--ink)">{{ $event->judul }}</td>
                    <td>{{ $event->tanggal_mulai->translatedFormat('d M Y') }}</td>
                    <td>
                        @if($event->is_expired)
                            <span class="badge badge-gray">Selesai</span>
                        @else
                            <span class="badge badge-green">Berjalan</span>
                        @endif
                    </td>
                    <td>{{ $event->evaluations_count }} evaluasi</td>
                    <td style="text-align:center;">
                        <a href="{{ route('admin.evaluasi.show', $event) }}"
                           title="Lihat Detail" class="icon-btn icon-btn-gray">
                            <i class="ti ti-eye" style="font-size:13px;"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">Belum ada data kegiatan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:16px;">
    {{ $events->links() }}
</div>

@endsection
