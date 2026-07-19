<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Galeri Zwageri - Zwageri Generation</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #ffffff;
            color: #0b2f22;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
        font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
        }
        /* =====================================
           PAGE
        ====================================== */
        .galeri-page {
            width: 100%;
            background: #ffffff;
        }

        .galeri-container {
            width: calc(100% - 80px);
            max-width: 1540px;
            margin: 0 auto;
        }

        /* =====================================
           HERO
           DISAMAKAN DENGAN MATERI
        ====================================== */
        .galeri-hero {
            padding: calc(70px + 28px) 0 30px;

            background:
                linear-gradient(
                    135deg,
                    #ffffff 0%,
                    #ffffff 62%,
                    #f2faf5 100%
                );
        }

        .galeri-eyebrow {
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

        .galeri-eyebrow::before {
            content: "";
            width: 30px;
            height: 2px;
            border-radius: 999px;
            background: #27a65f;
            flex-shrink: 0;
        }

        .galeri-title {
            margin: 0;

            color: #082f21;

            /* ukuran disamakan dengan materi terbaru */
            font-size: clamp(44px, 4vw, 68px);
            line-height: 1.02;

            font-weight: 900;
            letter-spacing: -3px;
        }

        .galeri-title span {
            color: #319657;
        }

        .galeri-description {
            max-width: 980px;

            margin: 22px 0 0;

            color: #50685d;
            font-size: 17px;
            line-height: 1.8;
        }

        /* =====================================
           CONTENT
           LANGSUNG DEKAT DENGAN HERO
        ====================================== */
        .galeri-content {
            padding: 28px 0 70px;
        }

        /* =====================================
           FILTER
        ====================================== */
        .galeri-filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 10px;

            margin: 0 0 34px;
        }

        .filter-btn {
            appearance: none;

            border: 1px solid #d5e9dc;
            outline: none;

            padding: 11px 20px;

            border-radius: 999px;

            background: #ffffff;
            color: #315b49;

            font-size: 13px;
            font-weight: 800;

            cursor: pointer;

            transition:
                background 0.2s ease,
                color 0.2s ease,
                border-color 0.2s ease,
                transform 0.2s ease;
        }

        .filter-btn:hover {
            transform: translateY(-2px);

            border-color: #23864d;
            color: #177443;
        }

        .filter-btn.active {
            background: #23864d;
            border-color: #23864d;
            color: #ffffff;
        }

        /* =====================================
           GRID
           5 CARD PER BARIS
        ====================================== */
        .galeri-grid {
            display: grid;

            grid-template-columns:
                repeat(5, minmax(0, 1fr));

            gap: 24px;

            align-items: stretch;
        }

        /* =====================================
           CARD
        ====================================== */
        .galeri-card {
            min-width: 0;
            height: 100%;

            display: flex;
            flex-direction: column;

            overflow: hidden;

            background: #ffffff;

            border: 1px solid #dbece2;
            border-radius: 24px;

            box-shadow:
                0 12px 30px
                rgba(16, 71, 45, 0.07);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .galeri-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 18px 38px
                rgba(16, 71, 45, 0.12);
        }

        /* =====================================
           MEDIA
        ====================================== */
        .galeri-media {
            position: relative;

            width: 100%;
            height: 230px;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #e8f4ec,
                    #f4faf6
                );
        }

        .galeri-image {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: cover;

            transition:
                transform 0.35s ease;
        }

        .galeri-card:hover .galeri-image {
            transform: scale(1.035);
        }

        /* =====================================
           FALLBACK IMAGE
        ====================================== */
        .galeri-fallback {
            width: 100%;
            height: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 20px;

            text-align: center;

            background:
                linear-gradient(
                    135deg,
                    #e8f4ec 0%,
                    #f4faf6 100%
                );
        }

        .galeri-fallback-icon {
            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #ffffff;
            color: #23824b;

            font-size: 24px;

            box-shadow:
                0 10px 24px
                rgba(19, 88, 52, 0.12);
        }

        /* =====================================
           BADGE COVER
        ====================================== */
        .cover-badge {
            position: absolute;

            top: 14px;
            right: 14px;

            z-index: 3;

            display: inline-flex;
            align-items: center;
            gap: 5px;

            padding: 7px 11px;

            border-radius: 999px;

            background:
                rgba(25, 126, 70, 0.94);

            color: #ffffff;

            font-size: 11px;
            font-weight: 800;

            box-shadow:
                0 6px 18px
                rgba(0, 0, 0, 0.12);
        }

        /* =====================================
           CARD BODY
        ====================================== */
        .galeri-card-body {
            flex: 1;

            display: flex;
            flex-direction: column;

            padding: 20px;
        }

        .galeri-category {
            width: fit-content;
            max-width: 100%;

            margin-bottom: 14px;

            padding: 7px 12px;

            border-radius: 999px;

            background: #eaf7ee;
            color: #16733f;

            font-size: 11px;
            font-weight: 800;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .galeri-card-title {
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

        .galeri-date {
            display: flex;
            align-items: center;

            gap: 7px;

            margin-bottom: 12px;

            color: #718178;

            font-size: 12px;
            line-height: 1.5;
        }

        .galeri-card-description {
            margin: 0 0 20px;

            color: #607368;

            font-size: 14px;
            line-height: 1.65;

            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;

            overflow: hidden;
        }

        /* =====================================
           ACTION
        ====================================== */
        .galeri-actions {
            margin-top: auto;

            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 9px;

            padding-top: 8px;
        }

        .galeri-btn {
            min-height: 42px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 7px;

            padding: 10px 14px;

            border-radius: 12px;

            background: #23864d;
            color: #ffffff;

            text-decoration: none;

            font-size: 12px;
            font-weight: 800;

            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }

        .galeri-btn:hover {
            transform: translateY(-2px);
            background: #176b3b;
        }

        /* =====================================
           EMPTY
        ====================================== */
        .galeri-empty {
            grid-column: 1 / -1;

            padding: 70px 20px;

            text-align: center;

            border:
                1px dashed #cfe4d7;

            border-radius: 24px;

            background: #f8fcf9;
            color: #6a7d72;
        }

        /* =====================================
           PAGINATION
        ====================================== */
        .galeri-pagination {
            margin-top: 42px;

            display: flex;
            justify-content: center;
        }

        /* =====================================
           RESPONSIVE
        ====================================== */
        @media (max-width: 1250px) {
            .galeri-grid {
                grid-template-columns:
                    repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .galeri-container {
                width: calc(100% - 48px);
            }

            .galeri-grid {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .galeri-container {
                width: calc(100% - 32px);
            }

            .galeri-hero {
                padding: 28px 0 26px;
            }

            .galeri-title {
                font-size: 48px;
                letter-spacing: -2px;
            }

            .galeri-description {
                font-size: 15px;
                line-height: 1.7;
            }

            .galeri-content {
                padding: 24px 0 60px;
            }

            .galeri-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

                gap: 16px;
            }

            .galeri-media {
                height: 200px;
            }
        }

        @media (max-width: 520px) {
            .galeri-grid {
                grid-template-columns: 1fr;
            }

            .galeri-title {
                font-size: 40px;
            }

            .galeri-media {
                height: 230px;
            }

            .filter-btn {
                padding: 10px 16px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    @include('partials.navbar')


    <main class="galeri-page">

        {{-- =================================
             HERO
        ================================== --}}
        <section class="galeri-hero">
            <div class="galeri-container">

                <div class="galeri-eyebrow">
                    Dokumentasi Kegiatan
                </div>

                <h1 class="galeri-title">
                    Galeri <span>Zwageri</span>
                </h1>

                <p class="galeri-description">
                    Dokumentasi berbagai kegiatan, prestasi, pembelajaran,
                    konservasi, serta perjalanan Zwageri Generation dalam
                    mengembangkan kreativitas dan kepedulian generasi muda.
                </p>

            </div>
        </section>


        {{-- =================================
             CONTENT
        ================================== --}}
        <section class="galeri-content">
            <div class="galeri-container">

                {{-- =================================
                     FILTER
                ================================== --}}
                <div class="galeri-filter">

                    <button
                        type="button"
                        class="filter-btn active"
                        data-filter="semua"
                    >
                        Semua
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="kegiatan"
                    >
                        Kegiatan
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="prestasi"
                    >
                        Prestasi
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="konservasi"
                    >
                        Aksi Lingkungan & Konservasi
                    </button>

                </div>


                {{-- =================================
                     GRID
                ================================== --}}
                <div class="galeri-grid">

                    @forelse($galeris as $item)

                        @php
                            /*
                            |--------------------------------------------------------------------------
                            | FOTO GALERI
                            |--------------------------------------------------------------------------
                            | Mendukung:
                            | - cover
                            | - foto
                            | - thumbnail
                            */

                            $fotoUrl = null;

                            if (!empty($item->cover)) {
                                $fotoUrl = asset(
                                    'storage/' .
                                    ltrim($item->cover, '/')
                                );
                            }
                            elseif (!empty($item->foto)) {
                                $fotoUrl = asset(
                                    'storage/' .
                                    ltrim($item->foto, '/')
                                );
                            }
                            elseif (!empty($item->thumbnail)) {
                                $fotoUrl = asset(
                                    'storage/' .
                                    ltrim($item->thumbnail, '/')
                                );
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | KATEGORI
                            |--------------------------------------------------------------------------
                            */

                            $kategori = strtolower(
                                trim(
                                    $item->kategori ?? 'kegiatan'
                                )
                            );
                        @endphp


                        <article
                            class="galeri-card"
                            data-category="{{ $kategori }}"
                        >

                            {{-- =================================
                                 MEDIA
                            ================================== --}}
                            <div class="galeri-media">

                                @if($fotoUrl)

                                    <img
                                        src="{{ $fotoUrl }}"
                                        alt="{{ $item->judul ?? 'Galeri Zwageri' }}"
                                        class="galeri-image"
                                        loading="lazy"

                                        onerror="
                                            this.style.display='none';
                                            this.nextElementSibling.style.display='flex';
                                        "
                                    >

                                    <div
                                        class="galeri-fallback"
                                        style="display:none;"
                                    >
                                        <div class="galeri-fallback-icon">
                                            🖼
                                        </div>
                                    </div>

                                @else

                                    <div class="galeri-fallback">
                                        <div class="galeri-fallback-icon">
                                            🖼
                                        </div>
                                    </div>

                                @endif


                                {{-- =================================
                                     BADGE COVER
                                ================================== --}}
                                @if(
                                    ($item->is_cover ?? false) ||
                                    ($item->cover ?? false)
                                )

                                    <span class="cover-badge">
                                        ★ Cover
                                    </span>

                                @endif

                            </div>


                            {{-- =================================
                                 BODY
                            ================================== --}}
                            <div class="galeri-card-body">

                                <span class="galeri-category">
                                    {{
                                        ucfirst(
                                            $item->kategori
                                            ?? 'Kegiatan'
                                        )
                                    }}
                                </span>


                                <h2 class="galeri-card-title">
                                    {{
                                        $item->judul
                                        ?? $item->nama_kegiatan
                                        ?? 'Galeri Zwageri'
                                    }}
                                </h2>


                                {{-- =================================
                                     TANGGAL
                                ================================== --}}
                                @if(!empty($item->tanggal_kegiatan))

                                    <div class="galeri-date">

                                        <span>📅</span>

                                        <span>
                                            {{
                                                \Carbon\Carbon::parse(
                                                    $item->tanggal_kegiatan
                                                )->translatedFormat(
                                                    'd M Y'
                                                )
                                            }}
                                        </span>

                                    </div>

                                @endif


                                {{-- =================================
                                     DESKRIPSI
                                ================================== --}}
                                <p class="galeri-card-description">
                                    {{
                                        $item->deskripsi
                                        ?: 'Dokumentasi kegiatan Zwageri Generation.'
                                    }}
                                </p>


                                {{-- =================================
                                     ACTION
                                ================================== --}}
                                <div class="galeri-actions">

                                    <a
                                        href="{{ route('galeri.show', $item) }}"
                                        class="galeri-btn"
                                    >
                                        Lihat Galeri
                                        <span>→</span>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @empty

                        <div class="galeri-empty">
                            Belum ada galeri yang dipublikasikan.
                        </div>

                    @endforelse

                </div>


                {{-- =================================
                     PAGINATION
                ================================== --}}
                @if($galeris->hasPages())

                    <div class="galeri-pagination">
                        {{ $galeris->links() }}
                    </div>

                @endif

            </div>
        </section>

    </main>


    {{-- FOOTER --}}
    @include('partials.footer')


    {{-- =================================
         FILTER SCRIPT
    ================================== --}}
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const buttons =
                    document.querySelectorAll(
                        '.filter-btn'
                    );

                const cards =
                    document.querySelectorAll(
                        '.galeri-card'
                    );


                buttons.forEach(function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            const filter =
                                (
                                    this.dataset.filter
                                    || 'semua'
                                ).toLowerCase();


                            /* ==========================
                               ACTIVE BUTTON
                            ========================== */
                            buttons.forEach(
                                function (btn) {
                                    btn.classList.remove(
                                        'active'
                                    );
                                }
                            );

                            this.classList.add(
                                'active'
                            );


                            /* ==========================
                               FILTER CARD
                            ========================== */
                            cards.forEach(
                                function (card) {

                                    const category =
                                        (
                                            card.dataset.category
                                            || ''
                                        ).toLowerCase();


                                    if (
                                        filter === 'semua' ||
                                        category === filter
                                    ) {
                                        card.style.display =
                                            'flex';
                                    }
                                    else {
                                        card.style.display =
                                            'none';
                                    }

                                }
                            );

                        }
                    );

                });

            }
        );
    </script>

</body>
</html>
