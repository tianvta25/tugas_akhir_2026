{{-- resources/views/frontend/prestasi/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $prestasi->nama_prestasi }} - Zwageri Generation</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,700&display=swap"
        rel="stylesheet"
    >


    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        :root {
            --green-900: #0b2f20;
            --green-800: #123d2a;
            --green-700: #1f6f46;
            --green-600: #258653;
            --green-500: #2f9b61;
            --green-100: #e8f5ed;
            --green-50: #f4faf6;

            --text-dark: #102d20;
            --text-mid: #52685d;
            --text-light: #74877d;

            --white: #ffffff;
            --border: #dce8e0;
            --bg-soft: #f7faf8;

            --shadow:
                0 18px 50px rgba(16, 45, 32, 0.10);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text-dark);
            background: var(--white);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .wrap {
            width: min(1320px, calc(100% - 48px));
            margin: 0 auto;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 999;

            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);

            border-bottom: 1px solid rgba(18, 61, 42, 0.10);
        }

        .nav-inner {
            min-height: 86px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 32px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-menu a {
            font-size: .95rem;
            font-weight: 600;

            color: #203a2d;

            transition: .25s ease;
        }

        .nav-menu a:hover {
            color: var(--green-600);
        }

        .login-btn {
            padding: 11px 20px;

            border-radius: 12px;

            background: var(--green-700);
            color: white !important;

            box-shadow:
                0 8px 20px rgba(31, 111, 70, .20);
        }


        /* =====================================================
           BREADCRUMB
        ===================================================== */

        .breadcrumb-section {
            padding: 104px 0 18px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 9px;

            font-size: .88rem;
            color: var(--text-light);
        }

        .breadcrumb a {
            transition: .25s ease;
        }

        .breadcrumb a:hover {
            color: var(--green-600);
        }

        .breadcrumb i {
            font-size: .72rem;
            color: #9aa9a0;
        }

        .breadcrumb .current {
            color: var(--green-700);
            font-weight: 600;
        }


        /* =====================================================
           HERO DETAIL
        ===================================================== */

        .detail-hero {
            padding: 22px 0 90px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.08fr)
                minmax(0, .92fr);

            gap: 72px;
            align-items: center;
        }

        .detail-image-wrap {
            position: relative;

            min-height: 590px;

            overflow: hidden;

            border-radius: 30px;

            background: var(--green-100);

            box-shadow: var(--shadow);
        }

        .detail-image-wrap img {
            position: absolute;
            inset: 0;

            width: 100%;
            height: 100%;

            object-fit: cover;
        }

        .image-year {
            position: absolute;
            top: 24px;
            right: 24px;

            min-width: 78px;

            padding: 11px 17px;

            border-radius: 999px;

            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(12px);

            color: var(--green-700);

            font-size: .92rem;
            font-weight: 800;

            text-align: center;

            box-shadow:
                0 8px 24px rgba(10, 45, 30, .14);
        }

        .detail-content {
            min-width: 0;
        }

        .eyebrow {
            display: flex;
            align-items: center;

            gap: 12px;

            margin-bottom: 18px;

            color: var(--green-700);

            font-size: .79rem;
            font-weight: 800;
            letter-spacing: .17em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";

            width: 28px;
            height: 2px;

            background: var(--green-500);
        }

        .detail-title {
            margin-bottom: 22px;

            font-family: 'Manrope', sans-serif;

            font-size: clamp(
                1.8rem,
                3vw,
                2.6rem
            );

            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.045em;

            color: var(--green-900);
        }

        .detail-title span {
            color: var(--green-500);
        }

        .badge-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 10px;

            margin-bottom: 28px;
        }

        .badge {
            display: inline-flex;
            align-items: center;

            gap: 7px;

            padding: 9px 14px;

            border-radius: 999px;

            font-size: .8rem;
            font-weight: 700;
        }

        .badge-rank {
            background: #fff6d9;
            color: #8b6510;
        }

        .badge-level {
            background: var(--green-100);
            color: var(--green-700);
        }

        .detail-description {
            margin-bottom: 30px;

            color: var(--text-mid);

            font-size: 1rem;
            line-height: 1.9;
        }


        /* =====================================================
           INFO
        ===================================================== */

        .info-list {
            display: grid;
            grid-template-columns: 1fr 1fr;

            gap: 14px;

            margin-bottom: 34px;
        }

        .info-item {
            padding: 18px 19px;

            border: 1px solid var(--border);
            border-radius: 16px;

            background: var(--bg-soft);
        }

        .info-label {
            display: flex;
            align-items: center;

            gap: 7px;

            margin-bottom: 6px;

            color: var(--text-light);

            font-size: .72rem;
            font-weight: 700;

            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .info-label i {
            color: var(--green-600);
        }

        .info-value {
            color: var(--green-900);

            font-size: .94rem;
            font-weight: 700;

            line-height: 1.5;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;

            gap: 10px;

            padding: 13px 20px;

            border-radius: 13px;

            background: var(--green-700);
            color: white;

            font-size: .9rem;
            font-weight: 700;

            box-shadow:
                0 10px 24px rgba(31, 111, 70, .18);

            transition:
                transform .25s ease,
                background .25s ease;
        }

        .back-btn:hover {
            background: var(--green-800);
            transform: translateY(-2px);
        }


        /* =====================================================
           CERITA / DESKRIPSI
        ===================================================== */

        .story-section {
            padding: 90px 0;

            background: var(--bg-soft);
        }

        .story-grid {
            display: grid;
            grid-template-columns:
                minmax(0, .72fr)
                minmax(0, 1.28fr);

            gap: 80px;
            align-items: start;
        }

        .story-title {
            font-family: 'Manrope', sans-serif;

            font-size: clamp(
                2rem,
                3.8vw,
                3.8rem
            );

            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -.04em;

            color: var(--green-900);
        }

        .story-title span {
            color: var(--green-500);
        }

        .story-content {
            padding-top: 6px;

            color: var(--text-mid);

            font-size: 1.02rem;
            line-height: 2;
        }

        .story-content p {
            margin-bottom: 18px;
        }

        .story-content p:last-child {
            margin-bottom: 0;
        }


        /* =====================================================
           PRESTASI LAINNYA
        ===================================================== */

        .other-section {
            padding: 100px 0 110px;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;

            gap: 30px;

            margin-bottom: 42px;
        }

        .section-title {
            font-family: 'Manrope', sans-serif;

            font-size: clamp(
                2rem,
                3.6vw,
                3.7rem
            );

            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -.04em;

            color: var(--green-900);
        }

        .section-title span {
            color: var(--green-500);
        }

        .all-link {
            display: inline-flex;
            align-items: center;

            gap: 8px;

            color: var(--green-700);

            font-size: .9rem;
            font-weight: 700;

            transition: .25s ease;
        }

        .all-link:hover {
            gap: 12px;
            color: var(--green-500);
        }

        .other-grid {
            display: grid;
            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 26px;
        }

        .prestasi-card {
            display: block;

            overflow: hidden;

            border: 1px solid var(--border);
            border-radius: 22px;

            background: white;

            transition:
                transform .28s ease,
                box-shadow .28s ease;
        }

        .prestasi-card:hover {
            transform: translateY(-6px);

            box-shadow:
                0 20px 48px rgba(16, 45, 32, .12);
        }

        .card-image {
            position: relative;

            height: 255px;

            overflow: hidden;

            background: var(--green-100);
        }

        .card-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: transform .45s ease;
        }

        .prestasi-card:hover .card-image img {
            transform: scale(1.05);
        }

        .card-year {
            position: absolute;
            top: 16px;
            right: 16px;

            padding: 7px 12px;

            border-radius: 999px;

            background: rgba(255, 255, 255, .94);

            color: var(--green-700);

            font-size: .75rem;
            font-weight: 800;
        }

        .card-body {
            padding: 22px;
        }

        .card-rank {
            margin-bottom: 9px;

            color: var(--green-600);

            font-size: .75rem;
            font-weight: 800;

            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .card-title {
            margin-bottom: 12px;

            font-family: 'Manrope', sans-serif;

            color: var(--green-900);

            font-size: 1.08rem;
            font-weight: 800;

            line-height: 1.45;
        }

        .card-meta {
            display: flex;
            align-items: center;

            gap: 7px;

            color: var(--text-light);

            font-size: .8rem;
        }

        .card-meta i {
            color: var(--green-500);
        }


        /* =====================================================
           EMPTY IMAGE
        ===================================================== */

        .no-image {
            position: absolute;
            inset: 0;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            gap: 12px;

            color: var(--green-700);

            background:
                linear-gradient(
                    135deg,
                    #e8f5ed,
                    #f6fbf8
                );
        }

        .no-image i {
            font-size: 3rem;
        }

        .no-image span {
            font-size: .85rem;
            font-weight: 700;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .footer {
            padding: 34px 0;

            background: var(--green-900);
            color: rgba(255, 255, 255, .72);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;
        }

        .footer strong {
            color: white;
        }

        .footer p {
            font-size: .84rem;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1000px) {

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .detail-image-wrap {
                min-height: 520px;
            }

            .story-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .other-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 820px) {

            .nav-menu {
                gap: 18px;
            }

            .nav-menu a {
                font-size: .85rem;
            }

            .brand-text strong {
                font-size: 1rem;
            }
        }

        @media (max-width: 700px) {

            .wrap {
                width: min(
                    100% - 30px,
                    1320px
                );
            }

            .nav-inner {
                min-height: 74px;
            }

            .nav-menu a:not(.login-btn) {
                display: none;
            }

            .brand-logo {
                width: 38px;
                height: 38px;
            }

            .brand-text strong {
                font-size: .9rem;
            }

            .brand-text span {
                font-size: .63rem;
            }

            .detail-hero {
                padding-bottom: 65px;
            }

            .detail-image-wrap {
                min-height: 390px;
                border-radius: 22px;
            }

            .detail-grid {
                gap: 36px;
            }

            .detail-title {
                font-size: clamp(1.8rem, 3vw, 2.6rem);
                line-height: 1.2;
            }

            .info-list {
                grid-template-columns: 1fr;
            }

            .story-section {
                padding: 65px 0;
            }

            .other-section {
                padding: 70px 0 80px;
            }

            .section-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .other-grid {
                grid-template-columns: 1fr;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
            /* Pastikan brand navbar konsisten di semua halaman */
            .navbar .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #3dab69;
            line-height: 1.1;
            }

            .navbar .brand-sub {
            display: block;
            margin-top: 3px;
            color: #6b7280;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            }
        }
    </style>
</head>

<body>

{{-- =====================================================
     NAVBAR
===================================================== --}}
@include('partials.navbar')


{{-- =====================================================
     BREADCRUMB
===================================================== --}}
<section class="breadcrumb-section">
    <div class="wrap">

        <div class="breadcrumb">

            <a href="{{ url('/') }}">
                Beranda
            </a>

            <i class="bi bi-chevron-right"></i>

            <a href="{{ route('prestasi.index') }}">
                Prestasi
            </a>

            <i class="bi bi-chevron-right"></i>

            <span class="current">
                Detail
            </span>

        </div>

    </div>
</section>


{{-- =====================================================
     HERO DETAIL
===================================================== --}}
<section class="detail-hero">
    <div class="wrap">

        <div class="detail-grid">

            {{-- FOTO --}}
            <div class="detail-image-wrap">

                @if($prestasi->foto)

                    <img
                        src="{{ asset('storage/' . $prestasi->foto) }}"
                        alt="{{ $prestasi->nama_prestasi }}"
                    >

                @else

                    <div class="no-image">
                        <i class="bi bi-trophy"></i>
                        <span>Foto prestasi belum tersedia</span>
                    </div>

                @endif

                <div class="image-year">
                    {{ $prestasi->tahun }}
                </div>

            </div>


            {{-- KONTEN --}}
            <div class="detail-content">

                <div class="eyebrow">
                    Detail Prestasi
                </div>

                <h1 class="detail-title">
                    {{ $prestasi->nama_prestasi }}
                </h1>

                <div class="badge-row">

                    <span class="badge badge-rank">
                        <i class="bi bi-trophy-fill"></i>
                        {{ $prestasi->peringkat }}
                    </span>

                    <span class="badge badge-level">
                        <i class="bi bi-award"></i>
                        {{ ucfirst($prestasi->tingkat) }}
                    </span>

                </div>

                @if($prestasi->deskripsi)
                    <p class="detail-description">
                        {{ \Illuminate\Support\Str::limit(
                            $prestasi->deskripsi,
                            260
                        ) }}
                    </p>
                @else
                    <p class="detail-description">
                        Pencapaian ini menjadi bagian dari perjalanan
                        Zwageri Generation dalam mengembangkan potensi,
                        kreativitas, seni, budaya lokal, serta semangat
                        generasi muda untuk terus berkembang.
                    </p>
                @endif


                {{-- INFO --}}
                <div class="info-list">

                    <div class="info-item">

                        <div class="info-label">
                            <i class="bi bi-building"></i>
                            Penyelenggara
                        </div>

                        <div class="info-value">
                            {{ $prestasi->penyelenggara }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            <i class="bi bi-calendar-event"></i>
                            Tahun
                        </div>

                        <div class="info-value">
                            {{ $prestasi->tahun }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            <i class="bi bi-award"></i>
                            Tingkat
                        </div>

                        <div class="info-value">
                            {{ ucfirst($prestasi->tingkat) }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            <i class="bi bi-trophy"></i>
                            Peringkat
                        </div>

                        <div class="info-value">
                            {{ $prestasi->peringkat }}
                        </div>

                    </div>

                </div>


                <a
                    href="{{ route('prestasi.index') }}"
                    class="back-btn"
                >
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Prestasi
                </a>

            </div>

        </div>

    </div>
</section>

{{-- =====================================================
     PRESTASI LAINNYA
===================================================== --}}
@if($prestasiLainnya->count() > 0)
<section class="other-section">
    <div class="wrap">

        <div class="section-head">

            <div>

                <div class="eyebrow">
                    Pencapaian Lainnya
                </div>

                <h2 class="section-title">
                    Prestasi
                    <span>Lainnya</span>
                </h2>

            </div>


            <a
                href="{{ route('prestasi.index') }}"
                class="all-link"
            >
                Lihat Semua

                <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="other-grid">

            @foreach($prestasiLainnya as $item)

                <a
                    href="{{ route('prestasi.show', $item) }}"
                    class="prestasi-card"
                >

                    <div class="card-image">

                        @if($item->foto)

                            <img
                                src="{{ asset('storage/' . $item->foto) }}"
                                alt="{{ $item->nama_prestasi }}"
                            >

                        @else

                            <div class="no-image">
                                <i class="bi bi-trophy"></i>
                            </div>

                        @endif


                        <span class="card-year">
                            {{ $item->tahun }}
                        </span>

                    </div>


                    <div class="card-body">

                        <div class="card-rank">
                            {{ $item->peringkat }}
                            ·
                            {{ ucfirst($item->tingkat) }}
                        </div>

                        <h3 class="card-title">
                            {{ $item->nama_prestasi }}
                        </h3>

                        <div class="card-meta">

                            <i class="bi bi-building"></i>

                            <span>
                                {{ \Illuminate\Support\Str::limit(
                                    $item->penyelenggara,
                                    48
                                ) }}
                            </span>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </div>
</section>
@endif


{{-- =====================================================
     FOOTER
===================================================== --}}
@include('partials.footer')

</body>
</html>
