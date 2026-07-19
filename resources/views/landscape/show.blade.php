<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        {{ $landscape['nama'] }} — Zwageri Generation
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f8f5;
        }

        .detail-hero {
            min-height: 480px;

            display: flex;
            align-items: flex-end;

            padding: 4rem 1.5rem;

            background:
                linear-gradient(
                    135deg,
                    #102d20 0%,
                    #1b4332 60%,
                    #2d6a4f 100%
                );
        }

        .detail-wrap {
            width: 100%;
            max-width: 1050px;

            margin: 0 auto;
        }

        .detail-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 2rem;

            color: #d6efe0;

            font-size: 0.9rem;
            font-weight: 700;

            text-decoration: none;
        }

        .detail-location {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-bottom: 1rem;

            color: #a8d5b8;

            font-size: 0.78rem;
            font-weight: 700;

            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .detail-title {
            max-width: 800px;

            margin: 0;

            color: #ffffff;

            font-size: clamp(2.5rem, 7vw, 5rem);
            font-weight: 800;

            letter-spacing: -0.045em;
            line-height: 1.05;
        }

        .detail-body {
            padding: 4rem 1.5rem 5rem;
        }

        .detail-content {
            max-width: 800px;

            margin: 0 auto;

            padding: 2rem;

            background: #ffffff;

            border: 1px solid #dce9e0;
            border-radius: 22px;

            box-shadow:
                0 14px 40px rgba(27, 67, 50, 0.07);
        }

        .detail-icon {
            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 1.5rem;

            border-radius: 16px;

            background: #d6efe0;

            color: #2d6a4f;

            font-size: 1.45rem;
        }

        .detail-content h2 {
            margin-bottom: 1rem;

            color: #1b4332;

            font-size: 1.5rem;
        }

        .detail-content p {
            margin: 0;

            color: #6b7280;

            font-size: 1rem;
            line-height: 1.9;
        }
        /* =========================================
   HERO DETAIL LANDSCAPE DENGAN FOTO
========================================= */
.landscape-detail-hero{
    position:relative;
    min-height:520px;
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    display:flex;
    align-items:flex-end;
    overflow:hidden;
}

.landscape-detail-hero-inner{
    width:100%;
    max-width:1200px;
    margin:0 auto;
    padding:0 1.5rem 4.5rem;
}

.landscape-detail-meta{
    display:flex;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:2rem;
}

.landscape-back,
.landscape-location{
    display:inline-flex;
    align-items:center;
    gap:7px;
    margin:0;
    padding:0;
    line-height:1;
}

.landscape-back i,
.landscape-location i{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    margin:0;
    padding:0;
    line-height:1;
    font-size:1rem;
    vertical-align:middle;
}

.landscape-back{
    display:inline-flex;
    align-items:center;
    gap:8px;

    margin:0;
    padding:0;

    color:#ffffff;
    text-decoration:none;

    font-size:.9rem;
    font-weight:700;
    line-height:1;

    transition:all .2s ease;
}

.landscape-back:hover{
    color:#aee4c0;
    transform:translateX(-3px);
}

.landscape-location{
    display:inline-flex;
    align-items:center;
    gap:7px;

    margin:0;
    padding:0;

    color:#aee4c0;

    font-size:.78rem;
    font-weight:700;
    line-height:1;

    letter-spacing:1.2px;
    text-transform:uppercase;
}

.landscape-detail-hero h1{
    margin:0;
    max-width:900px;
    color:#ffffff;
    font-family:'Outfit',sans-serif;
    font-size:clamp(3rem, 7vw, 6rem);
    font-weight:800;
    line-height:1;
    letter-spacing:-3px;
    text-shadow:0 4px 30px rgba(0,0,0,.25);
}

/* MOBILE */
@media(max-width:768px){
    .landscape-detail-hero{
        min-height:430px;
        background-position:center;
    }

    .landscape-detail-hero-inner{
        padding:0 1.25rem 3rem;
    }

    .landscape-detail-meta{
        margin-bottom:1.4rem;
        gap:10px;
    }

    .landscape-detail-hero h1{
        font-size:clamp(2.5rem, 12vw, 4rem);
        letter-spacing:-2px;
    }
}
.landscape-about{
    background:#ffffff;
    padding:5.5rem 0 6rem;
}

.landscape-about-container{
    width:100%;
    max-width:1180px;
    margin:0 auto;
    padding:0 2rem;
    text-align:center;
}

.landscape-about-title{
    margin:0;
    font-family:'Outfit', sans-serif;
    font-size:clamp(2.2rem, 4vw, 3.7rem);
    font-weight:500;
    line-height:1.2;
    letter-spacing:-1px;
    color:#111b16;
}

.landscape-about-divider{
    width:55px;
    height:3px;
    margin:1.5rem auto 2.2rem;
    border-radius:999px;
    background:#2f8a52;
}

.landscape-about-subtitle{
    margin:0 0 2.4rem;
    font-family:'Outfit', sans-serif;
    font-size:clamp(1.15rem, 2vw, 1.75rem);
    font-weight:600;
    line-height:1.4;
    letter-spacing:.3px;
    text-transform:uppercase;
    color:#111b16;
}

.landscape-about-description{
    max-width:1120px;
    margin:0 auto;
    font-family:'Outfit', sans-serif;
    font-size:1.05rem;
    font-weight:400;
    line-height:1.9;
    color:#3f5148;
    text-align:left;
}

/* TABLET */
@media(max-width:900px){
    .landscape-about{
        padding:4.5rem 0 5rem;
    }

    .landscape-about-container{
        padding:0 1.5rem;
    }

    .landscape-about-description{
        font-size:1rem;
        line-height:1.85;
    }
}

/* MOBILE */
@media(max-width:600px){
    .landscape-about{
        padding:3.5rem 0 4rem;
    }

    .landscape-about-container{
        padding:0 1.2rem;
    }

    .landscape-about-title{
        font-size:2rem;
        letter-spacing:-.5px;
    }

    .landscape-about-divider{
        margin:1.2rem auto 1.7rem;
    }

    .landscape-about-subtitle{
        font-size:1.05rem;
        line-height:1.5;
        margin-bottom:1.7rem;
    }

    .landscape-about-description{
        font-size:.95rem;
        line-height:1.8;
        text-align:left;
    }
}
    </style>
</head>

<body>

<section class="landscape-detail-hero"
    style="background-image:
        linear-gradient(
            90deg,
            rgba(8, 43, 29, 0.92) 0%,
            rgba(13, 70, 47, 0.78) 48%,
            rgba(13, 70, 47, 0.35) 100%
        ),
        url('{{ asset($landscape['gambar']) }}');">

    <div class="landscape-detail-hero-inner">

        <div class="landscape-detail-meta">
            <a href="{{ route('landscape.index') }}"
               class="landscape-back">
                <i class="bi bi-arrow-left"></i>
                Semua Landscape
            </a>

            <span class="landscape-location">
                <i class="bi bi-geo-alt-fill"></i>
                {{ $landscape['wilayah'] }}
            </span>
        </div>

        <h1>{{ $landscape['nama'] }}</h1>

    </div>
</section>


{{-- =========================================
     TENTANG LANDSCAPE
========================================= --}}
<section class="landscape-about">

    <div class="landscape-about-container">

        <h2 class="landscape-about-title">
            Tentang {{ $landscape['nama'] }}
        </h2>

        <div class="landscape-about-divider"></div>

        <h3 class="landscape-about-subtitle">
            RUANG BELAJAR, EDUKASI, DAN KEPEDULIAN LINGKUNGAN
        </h3>

        <p class="landscape-about-description">
            {{ $landscape['deskripsi'] }}
        </p>

    </div>

</section>

</body>
</html>
