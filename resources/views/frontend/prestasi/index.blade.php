@extends('layouts.frontend')

@section('title', 'Prestasi - Zwageri Generation')

@section('content')

@include('partials.navbar')

<style>
/* =========================================================
   HALAMAN PRESTASI
========================================================= */

.prestasi-page{
    background:#ffffff;
    color:#102d20;
}

.prestasi-container{
    width:100%;
    max-width:1280px;

    margin:0 auto;
    padding:0 2rem;
}


/* =========================================================
   HERO
========================================================= */

.prestasi-hero{
    padding:7rem 0 5.5rem;

    background:
        linear-gradient(
            135deg,
            #f4f9f6 0%,
            #ffffff 55%,
            #eef8f1 100%
        );
}

.prestasi-hero-inner{
    max-width:900px;
}

.prestasi-eyebrow{
    display:flex;
    align-items:center;
    gap:10px;

    margin-bottom:1.2rem;

    color:#2f8a52;

    font-size:.76rem;
    font-weight:800;

    letter-spacing:.15em;
    text-transform:uppercase;
}

.prestasi-eyebrow::before{
    content:'';

    width:28px;
    height:2px;

    background:#3dab69;
    border-radius:999px;
}

.prestasi-hero h1{
    margin:0 0 1.5rem;

    color:#102d20;

    font-size:clamp(3rem,6vw,5.8rem);
    font-weight:800;

    line-height:1;
    letter-spacing:-.055em;
}

.prestasi-hero h1 span{
    color:#2f8a52;
}

.prestasi-hero p{
    max-width:760px;

    margin:0;

    color:#557064;

    font-size:1rem;
    line-height:1.9;
}


/* =========================================================
   STATISTIK
========================================================= */

.prestasi-stats{
    margin-top:3rem;

    display:flex;
    align-items:center;

    gap:18px;
    flex-wrap:wrap;
}

.prestasi-stat{
    min-width:180px;

    padding:1.3rem 1.5rem;

    background:#ffffff;

    border:1px solid #dce9e0;
    border-radius:18px;

    box-shadow:
        0 10px 30px rgba(16,45,32,.05);
}

.prestasi-stat strong{
    display:block;

    margin-bottom:.3rem;

    color:#247447;

    font-size:1.8rem;
    font-weight:800;
}

.prestasi-stat span{
    color:#6b8175;

    font-size:.78rem;
    font-weight:600;

    letter-spacing:.04em;
}


/* =========================================================
   DAFTAR PRESTASI
========================================================= */

.prestasi-list{
    padding:6rem 0;
}

.prestasi-head{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;

    gap:2rem;

    margin-bottom:3rem;
}

.prestasi-head h2{
    margin:0;

    color:#102d20;

    font-size:clamp(2.2rem,4vw,3.8rem);
    font-weight:800;

    line-height:1.1;
    letter-spacing:-.045em;
}

.prestasi-head h2 span{
    color:#2f8a52;
}


/* =========================================================
   GRID
========================================================= */

.prestasi-grid{
    display:grid;

    grid-template-columns:
        repeat(3,minmax(0,1fr));

    gap:24px;
}


/* =========================================================
   CARD
========================================================= */

.prestasi-card{
    position:relative;

    display:flex;
    flex-direction:column;

    min-width:0;

    overflow:hidden;

    background:#ffffff;

    border:1px solid #dfe9e3;
    border-radius:24px;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.prestasi-card:hover{
    transform:translateY(-7px);

    border-color:#afd9bd;

    box-shadow:
        0 22px 50px rgba(16,45,32,.11);
}


/* FOTO */

.prestasi-card-image{
    position:relative;

    height:270px;

    overflow:hidden;

    background:#dcefe3;
}

.prestasi-card-image img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;

    transition:transform .5s ease;
}

.prestasi-card:hover
.prestasi-card-image img{
    transform:scale(1.045);
}


/* TAHUN */

.prestasi-year{
    position:absolute;

    top:18px;
    right:18px;

    padding:.55rem .8rem;

    background:rgba(255,255,255,.94);

    color:#1f6f42;

    border-radius:999px;

    font-size:.76rem;
    font-weight:800;

    box-shadow:
        0 8px 20px rgba(16,45,32,.12);

    backdrop-filter:blur(8px);
}


/* PLACEHOLDER */

.prestasi-no-image{
    width:100%;
    height:100%;

    display:flex;
    align-items:center;
    justify-content:center;

    color:#2f8a52;

    font-size:3rem;

    background:
        linear-gradient(
            135deg,
            #e2f2e7,
            #f5faf7
        );
}


/* BODY */

.prestasi-card-body{
    display:flex;
    flex-direction:column;

    flex:1;

    padding:1.6rem;
}

.prestasi-meta{
    display:flex;
    align-items:center;

    gap:8px;
    flex-wrap:wrap;

    margin-bottom:1rem;
}

.prestasi-badge{
    display:inline-flex;
    align-items:center;

    padding:.42rem .72rem;

    border-radius:999px;

    background:#dff2e6;

    color:#247447;

    font-size:.7rem;
    font-weight:800;

    letter-spacing:.04em;
    text-transform:uppercase;
}

.prestasi-rank{
    color:#718379;

    font-size:.76rem;
    font-weight:700;
}

.prestasi-card h3{
    margin:0 0 .9rem;

    color:#102d20;

    font-size:1.25rem;
    font-weight:800;

    line-height:1.4;
}

.prestasi-organizer{
    margin:0 0 1rem;

    color:#687f73;

    font-size:.86rem;
    line-height:1.65;
}

.prestasi-description{
    margin:0 0 1.4rem;

    color:#557064;

    font-size:.88rem;
    line-height:1.75;
}


/* TOMBOL DETAIL */

.prestasi-detail{
    display:inline-flex;
    align-items:center;

    gap:8px;

    width:max-content;

    margin-top:auto;

    padding:.72rem 1rem;

    background:#247447;

    color:#ffffff !important;

    border-radius:12px;

    text-decoration:none !important;

    font-size:.82rem;
    font-weight:700;

    transition:
        background .2s ease,
        transform .2s ease;
}

.prestasi-detail:hover{
    background:#195f35;

    color:#ffffff !important;

    transform:translateX(3px);
}

.prestasi-detail:visited{
    color:#ffffff !important;
}


/* =========================================================
   EMPTY
========================================================= */

.prestasi-empty{
    grid-column:1 / -1;

    padding:5rem 2rem;

    text-align:center;

    background:#f6faf7;

    border:1px dashed #bdd8c6;
    border-radius:24px;
}

.prestasi-empty h3{
    margin:0 0 .7rem;

    color:#102d20;

    font-size:1.4rem;
}

.prestasi-empty p{
    margin:0;

    color:#6b8175;
}


/* =========================================================
   PAGINATION
========================================================= */

.prestasi-pagination{
    margin-top:3rem;
}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:950px){

    .prestasi-grid{
        grid-template-columns:
            repeat(2,minmax(0,1fr));
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:650px){

    .prestasi-container{
        padding:0 1.2rem;
    }

    .prestasi-hero{
        padding:5rem 0 4rem;
    }

    .prestasi-grid{
        grid-template-columns:1fr;
    }

    .prestasi-head{
        align-items:flex-start;
        flex-direction:column;
    }

    .prestasi-card-image{
        height:240px;
    }

    .prestasi-stat{
        width:100%;
    }
}
.prestasi-card-link{
    display:block;
    text-decoration:none !important;
    color:inherit !important;
}

.prestasi-card-link:hover{
    text-decoration:none !important;
    color:inherit !important;
}

/* =========================================================
   PRESTASI GRID — 5 KARTU PER BARIS
========================================================= */

.prestasi-grid{
    display:grid !important;
    grid-template-columns:repeat(5, minmax(0, 1fr)) !important;
    gap:24px !important;
    align-items:stretch;
    width:100%;
}

.prestasi-card{
    width:100% !important;
    min-width:0;
    margin:0 !important;

    background:#ffffff;
    border:1px solid #dce9e1;
    border-radius:22px;
    overflow:hidden;

    display:flex;
    flex-direction:column;

    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.prestasi-card:hover{
    transform:translateY(-5px);
    box-shadow:0 18px 40px rgba(21, 75, 47, .12);
}


/* FOTO */
.prestasi-image{
    position:relative;

    width:100%;
    aspect-ratio:4 / 3;

    overflow:hidden;
    background:#edf5f0;
}

.prestasi-image img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;
    object-position:center;
}


/* LINK FOTO */
.prestasi-image-link{
    display:block;
    text-decoration:none !important;
}


/* TAHUN */
.prestasi-year{
    position:absolute;
    top:14px;
    right:14px;

    padding:7px 13px;

    background:rgba(255,255,255,.94);
    color:#1f7a49;

    border-radius:999px;

    font-size:.78rem;
    font-weight:800;
}


/* ISI KARTU */
.prestasi-content{
    padding:18px;

    display:flex;
    flex-direction:column;
    flex:1;
}


/* META */
.prestasi-meta{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;

    margin-bottom:12px;

    font-size:.76rem;
    color:#60756a;
}

.prestasi-level{
    padding:6px 10px;

    background:#e4f4e9;
    color:#1f7a49;

    border-radius:999px;

    font-size:.7rem;
    font-weight:800;
}


/* JUDUL */
.prestasi-content h3{
    margin:0 0 10px;

    color:#0d2d1d;

    font-size:1.05rem;
    line-height:1.4;
}


/* PARAGRAF */
.prestasi-content p{
    margin:0 0 10px;

    color:#60756a;

    font-size:.82rem;
    line-height:1.65;
}


/* TOMBOL */
.prestasi-detail-btn{
    margin-top:auto;

    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;

    width:max-content;

    padding:10px 14px;

    background:#237d4b;
    color:#ffffff !important;

    border-radius:12px;

    text-decoration:none !important;

    font-size:.78rem;
    font-weight:700;

    transition:.2s ease;
}

.prestasi-detail-btn:hover{
    background:#175f38;
    transform:translateY(-2px);
}


/* TABLET BESAR */
@media(max-width:1200px){

    .prestasi-grid{
        grid-template-columns:repeat(3, minmax(0, 1fr)) !important;
    }
}


/* TABLET */
@media(max-width:800px){

    .prestasi-grid{
        grid-template-columns:repeat(2, minmax(0, 1fr)) !important;
    }
}


/* MOBILE */
@media(max-width:520px){

    .prestasi-grid{
        grid-template-columns:1fr !important;
    }
}
/* =========================================================
   HERO PRESTASI TANPA STATISTIK
========================================================= */

.prestasi-hero {
    min-height: auto;
    padding: 70px 0 55px;
}

.prestasi-desc{
    max-width: 850px;
    margin-bottom: 0 !important;
}

.prestasi-list-section{
    padding: 4.5rem 0 6rem;
}

.prestasi-list-title{
    margin: .8rem 0 2.5rem;

    font-size: clamp(2.5rem, 5vw, 4.5rem);
    line-height: 1.05;

    color: #0d2d1d;
}

.prestasi-list-title em{
    color: #2f9457;
    font-style: normal;
}
/* =========================================
   FIX GAP HERO KE DAFTAR PRESTASI
========================================= */

.prestasi-hero {
    min-height: auto !important;
    height: auto !important;
    padding-top: 70px !important;
    padding-bottom: 55px !important;
    margin-bottom: 0 !important;
}

.prestasi-list-section {
    padding: 55px 0 90px;
}

.prestasi-grid {
    margin-top: 0 !important;
}
/* ========================================
   PAKSA HAPUS JARAK SEBELUM KARTU PRESTASI
======================================== */

.prestasi-daftar-fix {
    padding: 0 0 90px !important;
    margin-top: -45px !important;
}

.prestasi-daftar-fix > div {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

.prestasi-daftar-fix .prestasi-grid {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

</style>


<div class="prestasi-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="prestasi-hero">

        <div class="prestasi-container">

            <div class="prestasi-hero-inner">

                <div class="prestasi-eyebrow">
                    Pencapaian Yang Telah Diraih
                </div>

                <h1>
                    Prestasi
                    <span>Zwageri</span>
                </h1>

                <p>
                    Berbagai pencapaian yang diraih oleh generasi muda
                    Zwageri melalui proses belajar, kreativitas,
                    kolaborasi, seni, budaya lokal, dan semangat
                    untuk terus berkembang.
                </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         DAFTAR
    ====================================================== --}}
    <section class="prestasi-section prestasi-daftar-fix">

        <div class="prestasi-container">

            <div class="prestasi-head">

                <div>


                </div>

            </div>


            {{-- GRID --}}
            <div class="prestasi-grid">

               @forelse($prestasi as $item)

    <article class="prestasi-card">

        <a href="{{ route('prestasi.show', $item) }}"
           class="prestasi-image-link">

            <div class="prestasi-image">

                @if($item->foto)
                    <img
                        src="{{ asset('storage/' . $item->foto) }}"
                        alt="{{ $item->nama_prestasi }}"
                    >
                @endif

                <span class="prestasi-year">
                    {{ $item->tahun }}
                </span>

            </div>

        </a>

        <div class="prestasi-content">

            <div class="prestasi-meta">
                <span class="prestasi-level">
                    {{ strtoupper($item->tingkat) }}
                </span>

                <span>
                    {{ $item->peringkat }}
                </span>
            </div>

            <h3>
                {{ $item->nama_prestasi }}
            </h3>

            <p>
                Diselenggarakan oleh
                <strong>{{ $item->penyelenggara }}</strong>
            </p>

            @if($item->deskripsi)
                <p>
                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                </p>
            @endif

            <a href="{{ route('prestasi.show', $item) }}"
               class="prestasi-detail-btn">
                Lihat Detail
                <span>→</span>
            </a>

        </div>

    </article>

@empty

    <div class="prestasi-empty">
        Belum ada data prestasi.
    </div>

@endforelse
            </div> {{-- PENUTUP .prestasi-grid --}}


            {{-- PAGINATION --}}
            @if($prestasi->hasPages())

                <div class="prestasi-pagination">
                    {{ $prestasi->links() }}
                </div>

            @endif

        </div>

    </section>

</div>

@endsection
