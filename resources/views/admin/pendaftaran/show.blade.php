@extends('layouts.admin')

@section('title', 'Pendaftar: ' . $event->judul)

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="header-row">
        <div class="header-with-back">
            <a href="{{ route('admin.pendaftaran.index') }}" class="back-btn">
                <i class="ti ti-arrow-left"></i>
            </a>
            <div>
                <div class="page-title">Pendaftar Kegiatan</div>
                <div class="page-subtitle">{{ $event->judul }}</div>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('admin.pendaftaran.export', $event->id) }}"
               class="btn btn-outline">
                <i class="ti ti-download"></i> Export CSV
            </a>
            <a href="{{ route('admin.events.edit', $event) }}"
               class="btn btn-green">
                <i class="ti ti-settings"></i> Pengaturan Event
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert-success">
        <i class="ti ti-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- INFO EVENT --}}
    <div class="card" style="margin-bottom:20px; padding:18px;">
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px;">
            <div>
                <div style="font-size:11px; color:var(--text-soft); text-transform:uppercase; font-weight:700; letter-spacing:.5px;">Total Pendaftar</div>
                <div style="font-size:22px; font-weight:800; color:var(--ink); margin-top:4px;">{{ $pendaftaran->total() }}</div>
            </div>
            <div>
                <div style="font-size:11px; color:var(--text-soft); text-transform:uppercase; font-weight:700; letter-spacing:.5px;">Kuota</div>
                <div style="font-size:22px; font-weight:800; color:var(--ink); margin-top:4px;">
                    {{ $event->kuota ?? '∞' }}
                </div>
            </div>
            <div>
                <div style="font-size:11px; color:var(--text-soft); text-transform:uppercase; font-weight:700; letter-spacing:.5px;">Sisa Kuota</div>
                <div style="font-size:22px; font-weight:800; margin-top:4px;
                    color:{{ $event->is_kuota_penuh ? '#D64545' : 'var(--ink)' }}">
                    {{ $event->kuota ? max(0, $event->kuota - $pendaftaran->total()) : '∞' }}
                </div>
            </div>
            <div>
                <div style="font-size:11px; color:var(--text-soft); text-transform:uppercase; font-weight:700; letter-spacing:.5px;">Status</div>
                <div style="margin-top:6px;">
                    @if($event->is_kuota_penuh)
                        <span class="badge badge-red">Kuota Penuh</span>
                    @elseif($event->is_pendaftaran_buka)
                        <span class="badge badge-green">Pendaftaran Dibuka</span>
                    @else
                        <span class="badge badge-gray">Pendaftaran Ditutup</span>
                    @endif
                </div>
            </div>
        </div>

        @if($event->kuota)
        <div style="margin-top:14px;">
            @php
                $persen = $event->kuota > 0
                    ? min(100, round(($pendaftaran->total() / $event->kuota) * 100))
                    : 0;
                $barColor = $persen >= 100 ? '#D64545' : ($persen >= 75 ? '#A8712B' : '#1F7A53');
            @endphp
            <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-soft); margin-bottom:6px;">
                <span>Kapasitas terisi</span>
                <span>{{ $persen }}%</span>
            </div>
            <div style="background:var(--bg); border-radius:10px; height:8px;">
                <div style="background:{{ $barColor }}; width:{{ $persen }}%; height:8px; border-radius:10px; transition:width .3s;"></div>
            </div>
        </div>
        @endif
    </div>

    {{-- TABEL PENDAFTAR --}}
    <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:1%;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP/WA</th>
                        <th>Usia</th>
                        <th>Tanggal Daftar</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $i => $item)
                        <tr>
                            <td>{{ $pendaftaran->firstItem() + $i }}</td>
                            <td style="font-weight:600; color:var(--ink);">{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_hp) }}"
                                   target="_blank"
                                   style="color:#1F7A53; text-decoration:none; font-weight:600;">
                                    <i class="ti ti-brand-whatsapp"></i> {{ $item->no_hp }}
                                </a>
                            </td>
                            <td>{{ $item->usia }} tahun</td>
                            <td>
                                <div>{{ $item->created_at->format('d M Y') }}</div>
                                <div style="font-size:11px; color:var(--text-soft);">{{ $item->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus data pendaftar {{ $item->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="ti ti-users-off"></i>
                                    Belum ada pendaftar untuk kegiatan ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($pendaftaran->hasPages())
    <div style="margin-top:18px; display:flex; justify-content:center;">
        {{ $pendaftaran->links() }}
    </div>
    @endif

</div>
@endsection
