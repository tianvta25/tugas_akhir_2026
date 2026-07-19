@extends('layouts.admin')

@section('title', 'Pendaftaran Event')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="header-row">
        <div>
            <div class="page-title">Pendaftaran Event</div>
            <div class="page-subtitle">Kelola data pendaftar untuk setiap kegiatan Zwageri Generation</div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert-success">
        <i class="ti ti-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- STAT CARDS --}}
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr); margin-bottom:20px;">
        <div class="stat-card">
            <div class="stat-icon green"><i class="ti ti-users"></i></div>
            <div class="stat-num">{{ \App\Models\Registration::count() }}</div>
            <div class="stat-label">Total Pendaftar</div>
            <div class="stat-trend"><i class="ti ti-arrow-up-right"></i> Semua event</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon teal"><i class="ti ti-calendar-event"></i></div>
            <div class="stat-num">{{ \App\Models\Event::where('buka_pendaftaran', true)->count() }}</div>
            <div class="stat-label">Event Buka Pendaftaran</div>
            <div class="stat-trend"><i class="ti ti-arrow-up-right"></i> Aktif sekarang</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="ti ti-clock"></i></div>
            <div class="stat-num">{{ \App\Models\Registration::whereDate('created_at', today())->count() }}</div>
            <div class="stat-label">Pendaftar Hari Ini</div>
            <div class="stat-trend"><i class="ti ti-arrow-up-right"></i> {{ today()->format('d M Y') }}</div>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('admin.pendaftaran.index') }}"
          style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, email, atau no HP..."
               class="form-control" style="flex:1; min-width:200px;">
        <select name="event_id" class="form-control" style="max-width:250px;">
            <option value="">Semua Event</option>
            @foreach($events as $ev)
                <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>
                    {{ $ev->judul }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-green"><i class="ti ti-filter"></i> Filter</button>
        @if(request('search') || request('event_id'))
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline">Reset</a>
        @endif
        <a href="{{ route('admin.pendaftaran.export.all', request()->only('search', 'event_id')) }}"
        class="btn btn-outline">
        <i class="ti ti-download"></i> Export CSV
        </a>
    </form>

    {{-- TABEL --}}
    <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:1%;">No</th>
                        <th>Nama Pendaftar</th>
                        <th>Event</th>
                        <th>Kontak</th>
                        <th>Usia</th>
                        <th>Tanggal Daftar</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $i => $item)
                        <tr>
                            <td>{{ $pendaftaran->firstItem() + $i }}</td>
                            <td>
                                <div style="font-weight:600; color:var(--ink);">{{ $item->nama }}</div>
                                <div style="font-size:11.5px; color:var(--text-soft);">{{ $item->email }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.pendaftaran.show', $item->event_id) }}"
                                   style="color:var(--ink); font-weight:600; text-decoration:none; font-size:13px;">
                                    {{ $item->event->judul ?? '-' }}
                                </a>
                            </td>
                            <td>
                                <div style="font-size:13px;">{{ $item->no_hp }}</div>
                            </td>
                            <td>{{ $item->usia }} tahun</td>
                            <td>
                                <div style="font-size:13px;">{{ $item->created_at->format('d M Y') }}</div>
                                <div style="font-size:11px; color:var(--text-soft);">{{ $item->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td style="text-align:right;">
                                <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus data pendaftar ini?')">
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
                                    Belum ada pendaftar.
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
        {{ $pendaftaran->withQueryString()->links() }}
    </div>
    @endif

</div>
@endsection
