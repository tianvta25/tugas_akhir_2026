<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Landscape Binaan — Zwageri Generation</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f8f5;
            color: #173d2a;
        }

        .landscape-page-hero {
            padding: 8rem 1.5rem 4rem;
            background:
                linear-gradient(
                    135deg,
                    #102d20 0%,
                    #1b4332 55%,
                    #2d6a4f 100%
                );
        }

        .page-wrap {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 1rem;

            color: #a8d5b8;

            font-size: 0.78rem;
            font-weight: 700;

            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .page-title {
            margin: 0 0 1rem;

            color: #fff;

            font-size: clamp(2.4rem, 6vw, 4.5rem);
            font-weight: 800;

            letter-spacing: -0.04em;
        }

        .page-desc {
            max-width: 650px;

            margin: 0;

            color: rgba(255,255,255,0.65);

            font-size: 1rem;
            line-height: 1.85;
        }

        .landscape-list {
            padding: 4rem 1.5rem 5rem;
        }

        .landscape-list-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .landscape-list-card {
            position: relative;

            padding: 1.7rem;

            background: #fff;

            border: 1px solid #dce9e0;
            border-radius: 20px;

            text-decoration: none;

            transition:
                transform 0.25s,
                box-shadow 0.25s;
        }

        .landscape-list-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 16px 40px rgba(27, 67, 50, 0.10);
        }

        .landscape-list-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 1.2rem;

            border-radius: 14px;

            background: #d6efe0;

            color: #2d6a4f;

            font-size: 1.25rem;
        }

        .landscape-list-card h2 {
            margin-bottom: 0.4rem;

            color: #1b4332;

            font-size: 1.25rem;
        }

        .landscape-list-card span {
            color: #52a06c;

            font-size: 0.78rem;
            font-weight: 700;
        }

        .landscape-list-card p {
            margin-top: 0.9rem;
            margin-bottom: 0;

            color: #6b7280;

            font-size: 0.9rem;
            line-height: 1.75;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 2rem;

            color: #d6efe0;

            font-weight: 700;
        }

        @media(max-width: 700px) {
            .landscape-list-grid {
                grid-template-columns: 1fr;
            }
        }
        /* =========================================
   FOTO CARD LANDSCAPE
========================================= */

.landscape-card{
    display:block;
    padding:0;
    overflow:hidden;

    background:#ffffff;
    border:1px solid #dce9e0;
    border-radius:22px;

    color:inherit;
    text-decoration:none;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.landscape-card:hover{
    transform:translateY(-5px);
    border-color:#a8d5b8;
    box-shadow:0 16px 40px rgba(27,67,50,.12);
}

.landscape-card-image{
    width:calc(100% - 28px);
    height:240px;

    margin:14px 14px 0;

    overflow:hidden;
    background:#d6efe0;

    border-radius:18px;
}

.landscape-card-image img{
    width:100%;
    height:100%;
    display:block;

    object-fit:cover;
    object-position:center;

    border-radius:18px;

    transition:transform .45s ease;
}

.landscape-card:hover .landscape-card-image img{
    transform:scale(1.05);
}

.landscape-card-content{
    padding:1.8rem 2rem 2.2rem;
}

.landscape-card-content h3{
    margin:0 0 1rem;
    font-size:1.35rem;
    line-height:1.35;
    color:#102d20;
}

.landscape-card-content p{
    margin:0;
    max-width:100%;
    color:#6b7280;
    font-size:1rem;
    line-height:1.9;
}

.landscape-location{
    display:block;
    margin-bottom:.35rem;
    color:#2f8a52;
    font-size:.82rem;
    font-weight:700;
    line-height:1.4;
}

.landscape-card-location{
    display:block;
    margin-bottom:.4rem;

    color:#2f8a52;

    font-size:.78rem;
    font-weight:700;

    letter-spacing:.02em;
}

.landscape-card h3{
    margin:0 0 .9rem;

    color:#102d20;

    font-size:1.35rem;
    font-weight:600;
    line-height:1.3;
}

.landscape-card p{
    margin:0;

    color:#6b7280;

    font-size:.95rem;
    line-height:1.8;
}

/* =========================================
   MOBILE LANDSCAPE CARD
========================================= */
@media(max-width:768px){

    .landscape-list{
        padding:2.5rem 1rem 4rem;
    }

    .landscape-list-grid{
        grid-template-columns:1fr;
        gap:18px;
    }

    .landscape-card-image{
        width:calc(100% - 20px);
        height:210px;
        margin:10px 10px 0;
        border-radius:15px;
        overflow:hidden;
    }

    .landscape-card-image img{
        width:100%;
        height:100%;
        object-fit:cover;
        object-position:center;
        display:block;
        border-radius:15px;
    }

    .landscape-card-content{
        padding:1.5rem 1.5rem 2rem;
    }

    .landscape-card-location{
        display:block;
        margin-bottom:.45rem;
        font-size:.8rem;
        line-height:1.4;
    }

    .landscape-card-content h3{
        margin:0 0 1rem;
        font-size:1.25rem;
        line-height:1.35;
    }

    .landscape-card-content p{
        margin:0;
        font-size:.95rem;
        line-height:1.85;
    }
}
    </style>
</head>

<body>

<section class="landscape-page-hero">
    <div class="page-wrap">

        <a href="{{ url('/') }}" class="back-home">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda
        </a>

        <div class="page-label">
            <i class="bi bi-geo-alt-fill"></i>
            Jangkauan Program
        </div>

        <h1 class="page-title">
            Landscape Binaan
        </h1>

        <p class="page-desc">
            Mengenal wilayah jangkauan program Zwageri Generation
            dalam mendukung pembelajaran, pengembangan kapasitas,
            kreativitas, dan penyadartahuan lingkungan bagi
            generasi muda.
        </p>

    </div>
</section>


<section class="landscape-list">
    <div class="page-wrap">

        <div class="landscape-list-grid">

            @foreach($landscapes as $landscape)

    <a href="{{ route('landscape.show', $landscape['slug']) }}"
       class="landscape-card">

        {{-- FOTO --}}
        <div class="landscape-card-image">
            <img
                src="{{ asset($landscape['gambar']) }}"
                alt="{{ $landscape['nama'] }}"
            >
        </div>

        {{-- KONTEN --}}
        <div class="landscape-card-content">

            <span class="landscape-card-location">
                {{ $landscape['wilayah'] }}
            </span>

            <h3>
                {{ $landscape['nama'] }}
            </h3>

            <p>
                {{ $landscape['deskripsi'] }}
            </p>

        </div>

    </a>

@endforeach

        </div>

    </div>
</section>

</body>
</html>
