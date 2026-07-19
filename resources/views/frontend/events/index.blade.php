@extends('layouts.frontend')

@section('title', 'Events - Zwageri Generation')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    /* =================================
       HALAMAN
    ================================= */
    .events-page {
        width: 100%;
        background: #ffffff;
    }

    .events-container {
        width: calc(100% - 80px);
        max-width: 1540px;
        margin: 0 auto;
    }

    /* =================================
       HERO
       (disamakan dengan Materi & Galeri)
    ================================= */
    .events-hero {
        padding: 28px 0 30px;
        background: linear-gradient(135deg, #ffffff 0%, #ffffff 62%, #f2faf5 100%);
    }

    .events-eyebrow {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0 0 16px;
        color: #187a47;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
    }

    .events-eyebrow::before {
        content: "";
        width: 30px;
        height: 2px;
        border-radius: 999px;
        background: #27a65f;
        flex-shrink: 0;
    }

    .events-title {
        margin: 0;
        color: #082f21;
        font-size: clamp(44px, 4vw, 68px);
        line-height: 1.02;
        font-weight: 900;
        letter-spacing: -3px;
    }

    .events-title span {
        color: #319657;
    }

    .events-description {
        max-width: 980px;
        margin: 22px 0 0;
        color: #50685d;
        font-size: 17px;
        line-height: 1.8;
    }

    /* =================================
       CONTENT
    ================================= */
    .events-content {
        padding: 28px 0 70px;
    }

    /* =================================
       FILTER
    ================================= */
    .events-filter-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 0 0 34px;
    }

    .events-filter-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .events-filter-btn {
        appearance: none;
        border: 1px solid #d5e9dc;
        outline: none;
        padding: 11px 20px;
        border-radius: 999px;
        background: #ffffff;
        color: #315b49;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    .events-filter-btn:hover {
        transform: translateY(-2px);
        border-color: #23864d;
        color: #177443;
        text-decoration: none;
    }

    .events-filter-btn.active {
        background: #23864d;
        border-color: #23864d;
        color: #ffffff;
    }

    /* Varian warna kategori saat aktif */
    .events-filter-btn.active.kat-edukasi { background: #2f6fed; border-color: #2f6fed; }
    .events-filter-btn.active.kat-kreativitas { background: #e0a319; border-color: #e0a319; color: #2b2100; }
    .events-filter-btn.active.kat-lainnya { background: #5c6b64; border-color: #5c6b64; }
    .events-filter-btn.active.kat-semua { background: #0e2318; border-color: #0e2318; }

    /* =================================
       GRID
    ================================= */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        align-items: stretch;
    }

    /* =================================
       CARD
    ================================= */
    .events-card {
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dbece2;
        border-radius: 24px;
        box-shadow: 0 12px 30px rgba(16, 71, 45, 0.07);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        text-decoration: none;
    }

    .events-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 38px rgba(16, 71, 45, 0.12);
    }

    /* =================================
       MEDIA
    ================================= */
    .events-media {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #e8f4ec, #f4faf6);
    }

    .events-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .events-card:hover .events-image {
        transform: scale(1.035);
    }

    .events-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #e8f4ec 0%, #f4faf6 100%);
    }

    .events-fallback-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #ffffff;
        color: #23824b;
        font-size: 24px;
        box-shadow: 0 10px 24px rgba(19, 88, 52, 0.12);
    }

    /* =================================
       BADGE
    ================================= */
    .events-badge {
        position: absolute;
        top: 14px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 11px;
        border-radius: 999px;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    .events-badge-kategori {
        left: 14px;
    }

    .events-badge-status {
        right: 14px;
    }

    .bg-konservasi { background: rgba(35, 134, 77, 0.94); }
    .bg-edukasi { background: rgba(47, 111, 237, 0.94); }
    .bg-kreativitas { background: rgba(224, 163, 25, 0.94); color: #2b2100; }
    .bg-lainnya { background: rgba(92, 107, 100, 0.94); }

    .bg-selesai { background: rgba(14, 35, 24, 0.9); }
    .bg-penuh { background: rgba(200, 45, 45, 0.92); }
    .bg-dibuka { background: rgba(35, 134, 77, 0.94); }
    .bg-akandatang { background: rgba(200, 45, 45, 0.92); }

    /* =================================
       BODY
    ================================= */
    .events-card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 20px;
    }

    .events-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 8px;
        margin-bottom: 12px;
        color: #718178;
        font-size: 12px;
        line-height: 1.5;
    }

    .events-card-title {
        margin: 0 0 10px;
        color: #092f21;
        font-size: 18px;
        line-height: 1.35;
        font-weight: 800;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
    }

    .events-location {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #50685d;
        font-size: 13px;
        line-height: 1.5;
    }

    .events-card-description {
        margin: 0 0 20px;
        color: #607368;
        font-size: 14px;
        line-height: 1.65;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
    }

    /* =================================
       ACTION
    ================================= */
    .events-actions {
        margin-top: auto;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        padding-top: 8px;
    }

    .events-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .events-btn:hover {
        transform: translateY(-2px);
    }

    .events-btn-detail {
        background: #e9f7ee;
        color: #177443;
    }

    .events-btn-detail:hover {
        background: #d9f0e1;
        color: #177443;
    }

    .events-btn-daftar {
        background: #23864d;
        color: #ffffff;
    }

    .events-btn-daftar:hover {
        background: #176b3b;
        color: #ffffff;
    }

    /* =================================
       EMPTY
    ================================= */
    .events-empty {
        grid-column: 1 / -1;
        padding: 70px 20px;
        text-align: center;
        border: 1px dashed #cfe4d7;
        border-radius: 24px;
        background: #f8fcf9;
        color: #6a7d72;
    }

    /* =================================
       PAGINATION
    ================================= */
    .events-pagination {
        margin-top: 42px;
        display: flex;
        justify-content: center;
    }

    /* =================================
       RESPONSIVE
    ================================= */
    @media (max-width: 1250px) {
        .events-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 1000px) {
        .events-container {
            width: calc(100% - 48px);
        }
    }

    @media (max-width: 760px) {
        .events-container {
            width: calc(100% - 32px);
        }

        .events-hero {
            padding: 28px 0 26px;
        }

        .events-title {
            font-size: 48px;
            letter-spacing: -2px;
        }

        .events-description {
            font-size: 15px;
            line-height: 1.7;
        }

        .events-content {
            padding: 24px 0 60px;
        }

        .events-grid {
            grid-template-columns: 1fr;
        }

        .events-filter-row {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="events-page">

    {{-- =================================
         HERO
    ================================== --}}
    <section class="events-hero">
        <div class="events-container">

            <div class="events-eyebrow">
                Agenda &amp; Aktivitas
            </div>

            <h1 class="events-title">
                Kegiatan <span>Zwageri</span>
            </h1>

            <p class="events-description">
                Ikuti berbagai kegiatan seru bersama Zwageri Generation — dari
                konservasi, edukasi, hingga kreativitas.
            </p>

        </div>
    </section>


    {{-- =================================
         CONTENT
    ================================== --}}
    <section class="events-content">
        <div class="events-container">

            {{-- =========================
                 FILTER
            ========================== --}}
            <div class="events-filter-row">

                {{-- Filter Waktu --}}
                <div class="events-filter-group">
                    <a href="{{ route('events.index', array_merge(request()->query(), ['filter' => 'semua'])) }}"
                       class="events-filter-btn {{ $filter === 'semua' ? 'active' : '' }}">
                        Semua
                    </a>
                    <a href="{{ route('events.index', array_merge(request()->query(), ['filter' => 'mendatang'])) }}"
                       class="events-filter-btn {{ $filter === 'mendatang' ? 'active' : '' }}">
                        <i class="bi bi-arrow-up-circle"></i> Akan Datang
                    </a>
                    <a href="{{ route('events.index', array_merge(request()->query(), ['filter' => 'selesai'])) }}"
                       class="events-filter-btn {{ $filter === 'selesai' ? 'active' : '' }}">
                        <i class="bi bi-check-circle"></i> Sudah Selesai
                    </a>
                </div>

                {{-- Filter Kategori --}}
                <div class="events-filter-group">
                    <a href="{{ route('events.index', ['filter' => $filter]) }}"
                       class="events-filter-btn kat-semua {{ !$kategori ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach($kategoris as $kat)
                        @php
                            $katClass = [
                                'Konservasi'  => 'kat-konservasi',
                                'Edukasi'     => 'kat-edukasi',
                                'Kreativitas' => 'kat-kreativitas',
                                'Lainnya'     => 'kat-lainnya',
                            ][$kat] ?? 'kat-lainnya';
                        @endphp
                        <a href="{{ route('events.index', ['filter' => $filter, 'kategori' => $kat]) }}"
                           class="events-filter-btn {{ $katClass }} {{ $kategori === $kat ? 'active' : '' }}">
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>

            </div>


            {{-- =========================
                 GRID
            ========================== --}}
            <div class="events-grid">

                @forelse($events as $event)

                    @php
                        $badgeKategori = [
                            'Konservasi'  => 'bg-konservasi',
                            'Edukasi'     => 'bg-edukasi',
                            'Kreativitas' => 'bg-kreativitas',
                            'Lainnya'     => 'bg-lainnya',
                        ][$event->kategori] ?? 'bg-lainnya';

                        if ($event->is_expired) {
                            $statusLabel = 'Selesai';
                            $statusClass = 'bg-selesai';
                        } elseif ($event->is_kuota_penuh) {
                            $statusLabel = 'Kuota Penuh';
                            $statusClass = 'bg-penuh';
                        } elseif ($event->is_pendaftaran_buka) {
                            $statusLabel = 'Pendaftaran Dibuka';
                            $statusClass = 'bg-dibuka';
                        } else {
                            $statusLabel = 'Akan Datang';
                            $statusClass = 'bg-akandatang';
                        }
                    @endphp

                    <article class="events-card">

                        {{-- MEDIA --}}
                        <div class="events-media">

                            @if($event->gambar)
                                <img
                                    src="{{ asset('storage/' . $event->gambar) }}"
                                    alt="{{ $event->judul }}"
                                    class="events-image"
                                    loading="lazy"
                                >
                            @else
                                <div class="events-fallback">
                                    <div class="events-fallback-icon">📅</div>
                                </div>
                            @endif

                            <span class="events-badge events-badge-kategori {{ $badgeKategori }}">
                                {{ $event->kategori }}
                            </span>

                            <span class="events-badge events-badge-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                        </div>


                        {{-- BODY --}}
                        <div class="events-card-body">

                            <div class="events-meta">
                                <i class="bi bi-calendar3"></i>
                                {{ $event->tanggal_mulai->translatedFormat('d M Y') }}
                                @if($event->tanggal_selesai && $event->tanggal_selesai != $event->tanggal_mulai)
                                    — {{ $event->tanggal_selesai->translatedFormat('d M Y') }}
                                @endif
                                @if($event->waktu_mulai)
                                    <span>·</span>
                                    <i class="bi bi-clock"></i>
                                    {{ $event->waktu_mulai }}
                                @endif
                            </div>

                            <h2 class="events-card-title">
                                {{ $event->judul }}
                            </h2>

                            <div class="events-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>{{ $event->lokasi }}</span>
                            </div>

                            <p class="events-card-description">
                                {{ $event->deskripsi }}
                            </p>

                            <div class="events-actions">

                            <a href="{{ route('events.show', $event->slug) }}" class="events-btn events-btn-detail">
                            Lihat Detail <span>→</span>
                            </a>

                            @if($event->buka_evaluasi)
                            <a href="{{ route('evaluasi.create', $event->slug) }}" class="events-btn events-btn-daftar">
                            <i class="bi bi-pencil-square"></i> Berikan Evaluasi
                            </a>
                            @elseif($event->is_pendaftaran_buka && !$event->is_kuota_penuh)
                             <a href="{{ route('events.show', $event->slug) }}#form-daftar" class="events-btn events-btn-daftar">
                            <i class="bi bi-clipboard-check"></i> Daftar Sekarang
                            </a>
                            @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="events-empty">
                        Belum ada events
                        @if($kategori) dalam kategori "{{ $kategori }}" @endif
                        @if($filter === 'mendatang') yang akan datang @endif
                        @if($filter === 'selesai') yang sudah selesai @endif
                        . Pantau terus halaman ini untuk info kegiatan terbaru!
                    </div>

                @endforelse

            </div>


            {{-- =========================
                 PAGINATION
            ========================== --}}
            @if($events->hasPages())
                <div class="events-pagination">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            @endif

        </div>
    </section>

</div>

@endsection
