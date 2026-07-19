<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Materi Edukasi - Zwageri Generation</title>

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
        /* =================================
           HALAMAN
        ================================= */
        .materi-page {
            width: 100%;
            background: #ffffff;
        }

        .materi-container {
            width: calc(100% - 80px);
            max-width: 1540px;
            margin: 0 auto;
        }

        /* =================================
           HERO
        ================================= */
        .materi-hero {
        padding: 28px 0 30px;

        background:
        linear-gradient(
            135deg,
            #ffffff 0%,
            #ffffff 62%,
            #f2faf5 100%
        );
        }

        .materi-eyebrow {
            display: flex;
            align-items: center;
            gap: 14px;

            margin: 0 0 20px;

            color: #187a47;

            font-size: 14px;
            font-weight: 800;

            letter-spacing: 2.2px;
            text-transform: uppercase;
        }

        .materi-eyebrow::before {
            content: "";

            width: 30px;
            height: 2px;

            border-radius: 999px;

            background: #27a65f;

            flex-shrink: 0;
        }

        .materi-title {
        margin: 0;

        color: #082f21;

        font-size: clamp(42px, 4vw, 64px);
        line-height: 1.02;

        font-weight: 900;

        letter-spacing: -2.5px;
        }

        .materi-title span {
            color: #319657;
        }

        .materi-description {
        max-width: 900px;

        margin: 18px 0 0;

        color: #50685d;

        font-size: 16px;
        line-height: 1.7;
        }

        /* =================================
           CONTENT
        ================================= */
        .materi-content {
            padding: 26px 0 60px;
        }

        /* =================================
           FILTER
        ================================= */
        .materi-filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 10px;

            margin-bottom: 30px;
        }

        .materi-filter-btn {
            appearance: none;

            padding: 11px 20px;

            border: 1px solid #d5e9dc;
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

        .materi-filter-btn:hover {
            transform: translateY(-2px);

            border-color: #23864d;
            color: #177443;
        }

        .materi-filter-btn.active {
            background: #23864d;
            border-color: #23864d;
            color: #ffffff;
        }

        /* =================================
           GRID 5 CARD
        ================================= */
        .materi-grid {
    display: grid;

    grid-template-columns:
        repeat(5, minmax(0, 1fr));

    gap: 20px;

    align-items: stretch;
}

        /* =================================
           CARD
        ================================= */
        .materi-card {
            min-width: 0;
            width: 100%;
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

        .materi-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 18px 38px
                rgba(16, 71, 45, 0.12);
        }

        /* =================================
           MEDIA
        ================================= */
        .materi-media {
            position: relative;

            width: 100%;
            height: 180px;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #e8f4ec,
                    #f4faf6
                );
        }

        .materi-thumbnail {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: cover;

            transition:
                transform 0.35s ease;
        }

        .materi-card:hover
        .materi-thumbnail {
            transform: scale(1.035);
        }

        /* =================================
           FALLBACK
        ================================= */
        .materi-fallback {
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

        .materi-fallback-icon {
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

        /* =================================
           BADGE TYPE
        ================================= */
        .materi-type-badge {
            position: absolute;

            top: 14px;
            left: 14px;

            z-index: 3;

            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 7px 11px;

            border-radius: 999px;

            color: #ffffff;

            font-size: 11px;
            font-weight: 800;

            box-shadow:
                0 6px 18px
                rgba(0, 0, 0, 0.12);
        }

        .materi-type-video {
            background:
                rgba(8, 61, 39, 0.92);
        }

        .materi-type-ppt {
            background:
                rgba(190, 77, 25, 0.94);
        }

        .materi-type-poster {
            background:
                rgba(32, 125, 71, 0.94);
        }

        /* =================================
           PLAY VIDEO
        ================================= */
        .video-play {
            position: absolute;

            top: 50%;
            left: 50%;

            z-index: 4;

            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            transform:
                translate(-50%, -50%);

            border-radius: 50%;

            background:
                rgba(255, 255, 255, 0.96);

            color: #23824b;

            text-decoration: none;

            font-size: 20px;

            box-shadow:
                0 12px 30px
                rgba(0, 0, 0, 0.18);

            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }

        .video-play:hover {
            transform:
                translate(-50%, -50%)
                scale(1.08);

            background: #ffffff;
        }

        /* =================================
           BODY CARD
        ================================= */
        .materi-card-body {
    flex: 1;

    min-width: 0;

    display: flex;
    flex-direction: column;

    padding: 16px;
}

        .materi-category {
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

        .materi-card-title {
    width: 100%;

    margin: 0 0 8px;

    color: #092f21;

    font-size: 16px;
    line-height: 1.35;
    font-weight: 800;

    overflow-wrap: anywhere;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;
}

        .materi-card-description {
    width: 100%;

    margin: 0 0 14px;

    color: #607368;

    font-size: 13px;
    line-height: 1.55;

    overflow-wrap: anywhere;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;
}

        /* =================================
           ACTION
        ================================= */
        .materi-actions {
            margin-top: auto;

            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 9px;

            padding-top: 8px;
        }

        .materi-btn {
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

            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }

        .materi-btn:hover {
            transform: translateY(-2px);
        }

        .materi-btn-download {
            background: #23864d;
            color: #ffffff;
        }

        .materi-btn-download:hover {
            background: #176b3b;
        }

        .materi-btn-video {
            background: #e9f7ee;
            color: #177443;
        }

        .materi-btn-video:hover {
            background: #d9f0e1;
        }

        /* =================================
           EMPTY
        ================================= */
        .materi-empty {
            grid-column: 1 / -1;

            padding: 70px 20px;

            text-align: center;

            border: 1px dashed #cfe4d7;
            border-radius: 24px;

            background: #f8fcf9;
            color: #6a7d72;
        }

        .materi-empty-filter {
            display: none;

            grid-column: 1 / -1;

            padding: 50px 20px;

            text-align: center;

            border: 1px dashed #cfe4d7;
            border-radius: 24px;

            background: #f8fcf9;
            color: #6a7d72;
        }

        /* =================================
           PAGINATION
        ================================= */
        .materi-pagination {
            margin-top: 42px;

            display: flex;
            justify-content: center;
        }

        /* =================================
           RESPONSIVE
        ================================= */
        @media (max-width: 1250px) {
            .materi-grid {
                grid-template-columns:
                    repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .materi-container {
                width: calc(100% - 48px);
            }

            .materi-grid {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .materi-container {
                width: calc(100% - 32px);
            }

            .materi-hero {
                padding: calc(70px + 28px) 0 30px;
            }

            .materi-title {
                font-size: 48px;
                letter-spacing: -2px;
            }

            .materi-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

                gap: 16px;
            }

            .materi-media {
                height: 200px;
            }
        }

        @media (max-width: 520px) {
            .materi-grid {
                grid-template-columns: 1fr;
            }

            .materi-title {
                font-size: 40px;
            }

            .materi-media {
                height: 230px;
            }

            .materi-filter-btn {
                padding: 10px 16px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    @include('partials.navbar')


    <main class="materi-page">

        {{-- =================================
             HERO
        ================================= --}}
        <section class="materi-hero">

            <div class="materi-container">

                <div class="materi-eyebrow">
                    Materi Pembelajaran
                </div>

                <h1 class="materi-title">
                    Materi <span>Edukasi</span>
                </h1>

                <p class="materi-description">
                    Kumpulan materi pembelajaran Zwageri Generation yang dapat
                    digunakan sebagai sumber edukasi, pengetahuan, dan
                    pembelajaran bagi peserta.
                </p>

            </div>

        </section>


        {{-- =================================
             CONTENT
        ================================= --}}
        <section class="materi-content">

            <div class="materi-container">

                {{-- =========================
                     FILTER
                ========================== --}}
                <div class="materi-filter">

                    <button
                        type="button"
                        class="materi-filter-btn active"
                        data-filter="semua"
                    >
                        Semua
                    </button>

                    <button
                        type="button"
                        class="materi-filter-btn"
                        data-filter="video"
                    >
                        Video
                    </button>

                    <button
                        type="button"
                        class="materi-filter-btn"
                        data-filter="ppt"
                    >
                        PPT
                    </button>

                    <button
                        type="button"
                        class="materi-filter-btn"
                        data-filter="poster"
                    >
                        Poster
                    </button>

                </div>


                {{-- =========================
                     GRID
                ========================== --}}
                <div class="materi-grid">

                    @forelse($materi as $item)

                        @php
                            /*
                            |--------------------------------------------------------------------------
                            | TENTUKAN JENIS MATERI
                            |--------------------------------------------------------------------------
                            */

                            $ekstensiFile = $item->file_materi
                                ? strtolower(
                                    pathinfo(
                                        $item->file_materi,
                                        PATHINFO_EXTENSION
                                    )
                                )
                                : null;

                            /*
                            | Prioritas:
                            | 1. Video
                            | 2. PPT
                            | 3. Poster
                            */
                            if (!empty($item->link_video)) {
                                $jenisMateri = 'video';
                            } elseif (
                                in_array(
                                    $ekstensiFile,
                                    ['ppt', 'pptx']
                                )
                            ) {
                                $jenisMateri = 'ppt';
                            } else {
                                $jenisMateri = 'poster';
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | URL THUMBNAIL
                            |--------------------------------------------------------------------------
                            | Controller kamu menyimpan thumbnail ke:
                            | public/uploads/materi/thumbnail/
                            */
                            $thumbnailUrl = null;

                            if (!empty($item->thumbnail)) {
                                $thumbnailUrl = asset(
                                    'uploads/materi/thumbnail/' .
                                    $item->thumbnail
                                );
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | URL FILE MATERI
                            |--------------------------------------------------------------------------
                            */
                            $fileMateriUrl = null;

                            if (!empty($item->file_materi)) {
                                $fileMateriUrl = asset(
                                    'uploads/materi/files/' .
                                    $item->file_materi
                                );
                            }
                        @endphp


                        <article
                            class="materi-card"
                            data-type="{{ $jenisMateri }}"
                        >

                            {{-- =====================
                                 MEDIA
                            ====================== --}}
                            <div class="materi-media">

                                @if($thumbnailUrl)

                                    <img
                                        src="{{ $thumbnailUrl }}"
                                        alt="{{ $item->judul }}"
                                        class="materi-thumbnail"
                                        loading="lazy"

                                        onerror="
                                            this.style.display='none';

                                            const fallback =
                                                this.parentElement
                                                    .querySelector(
                                                        '.materi-fallback'
                                                    );

                                            if (fallback) {
                                                fallback.style.display='flex';
                                            }
                                        "
                                    >

                                    <div
                                        class="materi-fallback"
                                        style="display: none;"
                                    >
                                        <div
                                            class="materi-fallback-icon"
                                        >
                                            📚
                                        </div>
                                    </div>

                                @else

                                    <div class="materi-fallback">

                                        <div
                                            class="materi-fallback-icon"
                                        >
                                            📚
                                        </div>

                                    </div>

                                @endif


                                {{-- BADGE VIDEO --}}
                                @if($jenisMateri === 'video')

                                    <span
                                        class="
                                            materi-type-badge
                                            materi-type-video
                                        "
                                    >
                                        ▶ Video
                                    </span>

                                @endif


                                {{-- BADGE PPT --}}
                                @if($jenisMateri === 'ppt')

                                    <span
                                        class="
                                            materi-type-badge
                                            materi-type-ppt
                                        "
                                    >
                                        📊 PPT
                                    </span>

                                @endif


                                {{-- BADGE POSTER --}}
                                @if($jenisMateri === 'poster')

                                    <span
                                        class="
                                            materi-type-badge
                                            materi-type-poster
                                        "
                                    >
                                        🖼 Poster
                                    </span>

                                @endif


                                {{-- PLAY VIDEO --}}
                                @if(
                                    $jenisMateri === 'video' &&
                                    !empty($item->link_video)
                                )

                                    <a
                                        href="{{ $item->link_video }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="video-play"
                                        title="Lihat Video"
                                    >
                                        ▶
                                    </a>

                                @endif

                            </div>


                            {{-- =====================
                                 BODY
                            ====================== --}}
                            <div class="materi-card-body">

                                <span class="materi-category">
                                    {{
                                        $item->kategori
                                        ?: 'Materi Edukasi'
                                    }}
                                </span>


                                <h2 class="materi-card-title">
                                    {{ $item->judul }}
                                </h2>


                                <p class="materi-card-description">
                                    {{
                                        $item->deskripsi
                                        ?: 'Materi pembelajaran Zwageri Generation.'
                                    }}
                                </p>


                                {{-- =================
                                     ACTION
                                ================== --}}
                                <div class="materi-actions">

                                    @if($fileMateriUrl)

                                        <a
                                            href="{{ $fileMateriUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="
                                                materi-btn
                                                materi-btn-download
                                            "
                                        >
                                            📄 Unduh Materi
                                        </a>

                                    @endif


                                    @if(!empty($item->link_video))

                                        <a
                                            href="{{ $item->link_video }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="
                                                materi-btn
                                                materi-btn-video
                                            "
                                        >
                                            ▶ Lihat Video
                                        </a>

                                    @endif

                                </div>

                            </div>

                        </article>

                    @empty

                        <div class="materi-empty">
                            Belum ada materi edukasi yang dipublikasikan.
                        </div>

                    @endforelse


                    {{-- EMPTY KHUSUS FILTER --}}
                    <div
                        class="materi-empty-filter"
                        id="materiEmptyFilter"
                    >
                        Tidak ada materi pada kategori ini.
                    </div>

                </div>


                {{-- =========================
                     PAGINATION
                ========================== --}}
                @if(
                    method_exists($materi, 'hasPages') &&
                    $materi->hasPages()
                )

                    <div class="materi-pagination">
                        {{ $materi->links() }}
                    </div>

                @endif

            </div>

        </section>

    </main>


    {{-- FOOTER --}}
    @include('partials.footer')


    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const filterButtons =
                    document.querySelectorAll(
                        '.materi-filter-btn'
                    );

                const materiCards =
                    document.querySelectorAll(
                        '.materi-card'
                    );

                const emptyFilter =
                    document.getElementById(
                        'materiEmptyFilter'
                    );


                filterButtons.forEach(
                    function (button) {

                        button.addEventListener(
                            'click',
                            function () {

                                const selectedFilter =
                                    (
                                        this.dataset.filter
                                        || 'semua'
                                    ).toLowerCase();


                                /*
                                =========================
                                ACTIVE BUTTON
                                =========================
                                */
                                filterButtons.forEach(
                                    function (btn) {

                                        btn.classList.remove(
                                            'active'
                                        );

                                    }
                                );

                                this.classList.add(
                                    'active'
                                );


                                /*
                                =========================
                                FILTER CARD
                                =========================
                                */
                                let visibleCount = 0;

                                materiCards.forEach(
                                    function (card) {

                                        const cardType =
                                            (
                                                card.dataset.type
                                                || ''
                                            ).toLowerCase();


                                        const shouldShow =
                                            selectedFilter
                                                === 'semua'
                                            ||
                                            cardType
                                                === selectedFilter;


                                        if (shouldShow) {

                                            card.style.display =
                                                'flex';

                                            visibleCount++;

                                        } else {

                                            card.style.display =
                                                'none';

                                        }

                                    }
                                );


                                /*
                                =========================
                                EMPTY FILTER
                                =========================
                                */
                                if (emptyFilter) {

                                    if (
                                        visibleCount === 0
                                    ) {
                                        emptyFilter.style.display =
                                            'block';
                                    } else {
                                        emptyFilter.style.display =
                                            'none';
                                    }

                                }

                            }
                        );

                    }
                );

            }
        );
    </script>

</body>
</html>
