{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="section-title">Ringkasan Data</div>
<div class="stats-grid">

    <a href="{{ route('admin.materi.index') }}" class="stat-card">
        <div class="stat-icon green"><i class="ti ti-book"></i></div>
        <div class="stat-num">{{ $stats['materi'] }}</div>
        <div class="stat-label">Materi Edukasi</div>
        <div class="stat-trend"><i class="ti ti-trending-up"></i>Total materi tersimpan</div>
    </a>

    <a href="{{ route('admin.galeri.index') }}" class="stat-card">
        <div class="stat-icon blue"><i class="ti ti-photo"></i></div>
        <div class="stat-num">{{ $stats['galeri'] }}</div>
        <div class="stat-label">Galeri Foto</div>
        <div class="stat-trend"><i class="ti ti-trending-up"></i>Total foto tersimpan</div>
    </a>

    <a href="{{ route('admin.prestasi.index') }}" class="stat-card">
        <div class="stat-icon amber"><i class="ti ti-trophy"></i></div>
        <div class="stat-num">{{ $stats['prestasi'] }}</div>
        <div class="stat-label">Prestasi</div>
        <div class="stat-trend">
            <i class="ti ti-trending-up"></i>
            {{ \App\Models\Prestasi::whereYear('created_at', now()->year)->count() }} tahun ini
        </div>
    </a>

</div>

<div class="two-col">

    <div class="card">
        <div class="card-title">
            <i class="ti ti-activity"></i> Aktivitas Terbaru
        </div>

        @forelse($aktivitas as $log)
        <div class="activity-item">
            <div class="act-dot" style="background: {{ match(true) {
                str_contains($log->description, 'ditambahkan') => '#1F7A53',
                str_contains($log->description, 'diperbarui')  => '#2563A8',
                str_contains($log->description, 'dihapus')     => '#D64545',
                default => '#8AA098'
            } }};"></div>
            <div>
                <div class="act-text">
                    @if(str_contains($log->description, 'ditambahkan'))
                        <i class="ti ti-plus" style="color:#1F7A53;font-size:11px;"></i>
                    @elseif(str_contains($log->description, 'diperbarui'))
                        <i class="ti ti-edit" style="color:#2563A8;font-size:11px;"></i>
                    @elseif(str_contains($log->description, 'dihapus'))
                        <i class="ti ti-trash" style="color:#D64545;font-size:11px;"></i>
                    @endif
                    {{ $log->description }}
                    @if($log->causer)
                        <span style="color:var(--text-soft);font-size:10.5px;">oleh {{ $log->causer->name }}</span>
                    @endif
                </div>
                <div class="act-time">{{ $log->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:30px 0;color:var(--text-soft);">
            <i class="ti ti-activity" style="font-size:28px;display:block;margin-bottom:8px;"></i>
            <div style="font-size:12px;font-weight:600;">Belum ada aktivitas</div>
        </div>
        @endforelse
    </div>

    <div class="card">
        <div class="card-title">
            <i class="ti ti-chart-bar"></i> Statistik Data
        </div>
        <div id="barChart"></div>
    </div>

</div>

<div style="margin-top:6px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
        <div class="section-title" style="margin-bottom:0">
            🏆 Prestasi Terbaru
        </div>
        <a href="{{ route('admin.prestasi.index') }}"
           style="font-size:12px;color:#1F7A53;font-weight:700;text-decoration:none;">
            Lihat semua →
        </a>
    </div>

    <div class="card" style="padding:0;overflow:hidden">
        <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Prestasi</th>
                    <th>Peringkat</th>
                    <th>Kategori</th>
                    <th>Tingkat</th>
                    <th>Penyelenggara</th>
                    <th>Tahun</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prestasiTerbaru as $p)
                <tr>
                    <td style="font-weight:600;color:var(--ink)">{{ $p->nama_prestasi }}</td>
                    <td>
                        @php
                            $bc = str_contains($p->peringkat,'1') ? '#F6EEE2;color:#854f0b'
                                : (str_contains($p->peringkat,'2') ? '#F1F3F2;color:#444'
                                : (str_contains($p->peringkat,'3') ? '#F6E5DF;color:#7a3010'
                                : 'rgba(95,191,143,.14);color:#1F7A53'));
                        @endphp
                        <span class="badge" style="background:{{ $bc }}">{{ $p->peringkat }}</span>
                    </td>
                    <td>{{ $p->kategori }}</td>
                    <td>
                        @php
                            $tc = match($p->tingkat) {
                                'Provinsi'      => '#E7EFF8;color:#2563A8',
                                'Nasional'      => '#EFEAFB;color:#5b21b6',
                                'Internasional' => '#FBE9E9;color:#991b1b',
                                default         => 'rgba(95,191,143,.14);color:#1F7A53',
                            };
                        @endphp
                        <span class="badge" style="background:{{ $tc }}">{{ $p->tingkat }}</span>
                    </td>
                    <td>{{ $p->penyelenggara }}</td>
                    <td style="font-weight:700;color:var(--ink)">{{ $p->tahun }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:24px;color:var(--text-soft)">
                        Belum ada data prestasi —
                        <a href="{{ route('admin.prestasi.create') }}"
                           style="color:#1F7A53;font-weight:700;text-decoration:none">
                            Tambah sekarang
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function drawBarChart() {
        var data = [
            { label: 'Materi',   val: {{ $stats['materi'] }},   color: '#1F7A53' },
            { label: 'Galeri',   val: {{ $stats['galeri'] }},   color: '#2563A8' },
            { label: 'Prestasi', val: {{ $stats['prestasi'] }}, color: '#A8712B' },
        ];
        var max = Math.max(...data.map(d => d.val), 1);
        var chartH = 100;

        var html = '<div style="display:flex;gap:8px;padding:0 4px;height:' + (chartH + 40) + 'px;">';
        data.forEach(function(d) {
            var pct = Math.round((d.val / max) * chartH);
            html += '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;">';
            html += '<span style="font-size:10px;font-weight:800;color:' + d.color + ';margin-bottom:4px;">' + d.val + '</span>';
            html += '<div style="width:70%;min-height:4px;height:' + pct + 'px;background:' + d.color + ';border-radius:5px 5px 0 0;"></div>';
            html += '<div style="width:100%;height:1px;background:#E3EBE6;"></div>';
            html += '<span style="font-size:9.5px;color:#5B6B63;margin-top:6px;text-align:center;font-weight:600;">' + d.label + '</span>';
            html += '</div>';
        });
        html += '</div>';
        document.getElementById('barChart').innerHTML = html;
    }

    drawBarChart();
</script>
@endpush
