@extends('layouts.admin')

@section('title', 'Evaluasi: ' . $event->judul)

@section('content')

<div class="header-row">
    <div class="header-with-back">
        <a href="{{ route('admin.evaluasi.index') }}" class="back-btn">
            <i class="ti ti-arrow-left"></i>
        </a>
        <div>
            <div class="page-title">Evaluasi: {{ $event->judul }}</div>
            <div class="page-subtitle">{{ $totalEvaluasi }} peserta telah mengisi evaluasi</div>
        </div>
    </div>

    @if($totalEvaluasi > 0)
    <a href="{{ route('admin.evaluasi.export', $event) }}" class="btn btn-green">
        <i class="ti ti-download"></i> Export CSV
    </a>
    @endif
</div>

@if($totalEvaluasi === 0)

    <div class="card">
        <div class="empty-state">
            <i class="ti ti-star-off"></i>
            Belum ada evaluasi yang masuk untuk kegiatan ini.
        </div>
    </div>

@else

    {{-- STAT CARDS RATA-RATA --}}
    <div class="section-title">Rata-rata Penilaian</div>
    <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);">

        <div class="stat-card">
            <div class="stat-icon green"><i class="ti ti-book"></i></div>
            <div class="stat-num">{{ $rataRata['materi'] }}<span style="font-size:14px;color:var(--text-soft);">/5</span></div>
            <div class="stat-label">Materi Mudah Dipahami</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue"><i class="ti ti-user-star"></i></div>
            <div class="stat-num">{{ $rataRata['narasumber'] }}<span style="font-size:14px;color:var(--text-soft);">/5</span></div>
            <div class="stat-label">Narasumber Menguasai Materi</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber"><i class="ti ti-users"></i></div>
            <div class="stat-num">{{ $rataRata['panitia'] }}<span style="font-size:14px;color:var(--text-soft);">/5</span></div>
            <div class="stat-label">Pelayanan Panitia</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon rust"><i class="ti ti-heart"></i></div>
            <div class="stat-num">{{ $rataRata['manfaat'] }}<span style="font-size:14px;color:var(--text-soft);">/5</span></div>
            <div class="stat-label">Manfaat Kegiatan</div>
        </div>

    </div>

    {{-- DISTRIBUSI PILIHAN GANDA --}}
    <div class="two-col">

        <div class="card">
            <div class="card-title">
                <i class="ti ti-chart-pie"></i> Penilaian Keseluruhan
            </div>
            @foreach(['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'] as $opsi)
                @php
                    $jumlah = $distribusiPenilaian[$opsi] ?? 0;
                    $persen = $totalEvaluasi > 0 ? round(($jumlah / $totalEvaluasi) * 100) : 0;
                @endphp
                <div style="margin-bottom:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:600;color:var(--text);margin-bottom:5px;">
                        <span>{{ $opsi }}</span>
                        <span style="color:var(--text-mid);">{{ $jumlah }} ({{ $persen }}%)</span>
                    </div>
                    <div style="background:var(--bg);border-radius:8px;height:8px;overflow:hidden;">
                        <div style="width:{{ $persen }}%;height:100%;background:#1F7A53;border-radius:8px;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-title">
                <i class="ti ti-repeat"></i> Ikut Kegiatan Selanjutnya?
            </div>
            @foreach(['YA', 'Mungkin', 'Tidak'] as $opsi)
                @php
                    $jumlah = $distribusiIkutLagi[$opsi] ?? 0;
                    $persen = $totalEvaluasi > 0 ? round(($jumlah / $totalEvaluasi) * 100) : 0;
                    $warna = $opsi == 'YA' ? '#1F7A53' : ($opsi == 'Mungkin' ? '#A8712B' : '#D64545');
                @endphp
                <div style="margin-bottom:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:600;color:var(--text);margin-bottom:5px;">
                        <span>{{ $opsi }}</span>
                        <span style="color:var(--text-mid);">{{ $jumlah }} ({{ $persen }}%)</span>
                    </div>
                    <div style="background:var(--bg);border-radius:8px;height:8px;overflow:hidden;">
                        <div style="width:{{ $persen }}%;height:100%;background:{{ $warna }};border-radius:8px;"></div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

   {{-- TABEL JAWABAN INDIVIDUAL --}}
<div class="section-title">Jawaban Individual</div>
<div class="card" style="padding:0;overflow:hidden">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Penilaian</th>
                    <th>Materi</th>
                    <th>Narasumber</th>
                    <th>Panitia</th>
                    <th>Manfaat</th>
                    <th>Ikut Lagi?</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluations as $e)
                <tr>
                    <td style="font-weight:600;color:var(--ink)">{{ $e->nama_lengkap }}</td>
                    <td>
                        @php
                            $bc = match($e->penilaian_keseluruhan) {
                                'Sangat Baik' => 'badge-green',
                                'Baik'        => 'badge-blue',
                                'Cukup'       => 'badge-amber',
                                default       => 'badge-red',
                            };
                        @endphp
                        <span class="badge {{ $bc }}">{{ $e->penilaian_keseluruhan }}</span>
                    </td>
                    <td>{{ $e->rating_materi_mudah_dipahami }}/5</td>
                    <td>{{ $e->rating_narasumber_menguasai }}/5</td>
                    <td>{{ $e->rating_panitia_pelayanan }}/5</td>
                    <td>{{ $e->rating_manfaat_kegiatan }}/5</td>
                    <td>
                        <span class="badge {{ $e->ikut_kegiatan_selanjutnya == 'YA' ? 'badge-green' : ($e->ikut_kegiatan_selanjutnya == 'Mungkin' ? 'badge-amber' : 'badge-red') }}">
                            {{ $e->ikut_kegiatan_selanjutnya }}
                        </span>
                    </td>
                    <td style="white-space:nowrap;">{{ $e->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <button type="button" class="icon-btn icon-btn-blue"
                                onclick="document.getElementById('modal-eval-{{ $e->id }}').classList.add('open')">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL DETAIL PER EVALUASI --}}
@foreach($evaluations as $e)
<div id="modal-eval-{{ $e->id }}" class="eval-modal-overlay"
     onclick="if(event.target === this) this.classList.remove('open')">
    <div class="eval-modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div class="page-title" style="font-size:16px;">Detail Evaluasi — {{ $e->nama_lengkap }}</div>
            <button type="button" class="icon-btn icon-btn-gray"
                    onclick="document.getElementById('modal-eval-{{ $e->id }}').classList.remove('open')">
                <i class="ti ti-x"></i>
            </button>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
            <div><span class="form-label">Penilaian Umum</span><div>{{ $e->penilaian_keseluruhan }}</div></div>
            <div><span class="form-label">Ikut Kegiatan Lagi?</span><div>{{ $e->ikut_kegiatan_selanjutnya }}</div></div>
            <div><span class="form-label">Materi Mudah Dipahami</span><div>{{ $e->rating_materi_mudah_dipahami }}/5</div></div>
            <div><span class="form-label">Narasumber Menguasai Materi</span><div>{{ $e->rating_narasumber_menguasai }}/5</div></div>
            <div><span class="form-label">Pelayanan Panitia</span><div>{{ $e->rating_panitia_pelayanan }}/5</div></div>
            <div><span class="form-label">Manfaat Kegiatan</span><div>{{ $e->rating_manfaat_kegiatan }}/5</div></div>
        </div>

        <div style="margin-bottom:14px;">
            <span class="form-label">Manfaat yang Diperoleh</span>
            <div style="background:var(--bg);padding:10px 12px;border-radius:9px;font-size:13px;line-height:1.6;">
                {{ $e->manfaat_diperoleh }}
            </div>
        </div>

        <div>
            <span class="form-label">Saran atau Masukan</span>
            <div style="background:var(--bg);padding:10px 12px;border-radius:9px;font-size:13px;line-height:1.6;">
                {{ $e->saran }}
            </div>
        </div>

        <div style="margin-top:14px;font-size:11px;color:var(--text-soft);">
            Diisi pada {{ $e->created_at->format('d M Y, H:i') }} WIB
        </div>
    </div>
</div>
@endforeach

@push('styles')
<style>
.eval-modal-overlay{
    display:none; position:fixed; inset:0; z-index:1000;
    background:rgba(15,42,30,.5);
    align-items:center; justify-content:center; padding:20px;
}
.eval-modal-overlay.open{ display:flex; }
.eval-modal-box{
    background:#fff; border-radius:16px; padding:22px;
    max-width:560px; width:100%; max-height:85vh; overflow-y:auto;
}
</style>
@endpush

    <div style="margin-top:16px;">
        {{ $evaluations->links() }}
    </div>

@endif

@endsection
