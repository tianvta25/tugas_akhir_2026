@extends('layouts.frontend')

@section('title', 'After School Program - Zwageri Generation')

@section('content')

<style>
/* =========================================================
   HALAMAN AFTER SCHOOL PROGRAM
========================================================= */

.asp-page{
    background:#ffffff;
    color:#102d20;
}

/* =========================================================
   HERO
========================================================= */

.asp-hero{
    position:relative;
    min-height:520px;

    display:flex;
    align-items:flex-end;

    overflow:hidden;

    background:
        linear-gradient(
            90deg,
            rgba(8,43,29,.94) 0%,
            rgba(13,70,47,.82) 48%,
            rgba(13,70,47,.45) 100%
        ),
        url('{{ asset('images/asp/hero-asp.jpg') }}');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

.asp-hero-container{
    position:relative;
    z-index:2;

    width:100%;
    max-width:1200px;

    margin:0 auto;
    padding:0 2rem 4.8rem;
}

.asp-hero-label{
    display:inline-flex;
    align-items:center;
    gap:10px;

    margin-bottom:1.4rem;

    color:#aee4c0;

    font-size:.78rem;
    font-weight:700;

    letter-spacing:.14em;
    text-transform:uppercase;
}

.asp-hero-label::before{
    content:'';
    width:28px;
    height:2px;

    background:#5fd18a;
    border-radius:999px;
}

.asp-hero h1{
    max-width:850px;

    margin:0 0 1.4rem;

    color:#ffffff;

    font-size:clamp(3rem,7vw,6rem);
    font-weight:800;

    line-height:1;
    letter-spacing:-.055em;
}

.asp-hero h1 span{
    color:#8ee0aa;
}

.asp-hero-description{
    max-width:680px;

    margin:0;

    color:rgba(255,255,255,.78);

    font-size:1rem;
    line-height:1.85;
}


/* =========================================================
   PENGENALAN ASP
========================================================= */

.asp-intro{
    padding:6rem 0;
    background:#ffffff;
}

.asp-container{
    width:100%;
    max-width:1200px;

    margin:0 auto;
    padding:0 2rem;
}

.asp-intro-grid{
    display:grid;
    grid-template-columns:1fr 1fr;

    gap:5rem;
    align-items:center;
}


/* FOTO */

.asp-intro-image{
    position:relative;

    min-height:560px;

    overflow:hidden;

    border-radius:30px;
    background:#dcefe3;
}

.asp-intro-image img{
    width:100%;
    height:100%;

    position:absolute;
    inset:0;

    object-fit:cover;
    object-position:center;

    display:block;
}

.asp-image-badge{
    position:absolute;

    left:24px;
    right:24px;
    bottom:24px;

    max-width:340px;

    padding:1.3rem 1.4rem;

    background:rgba(255,255,255,.94);

    border-radius:18px;

    box-shadow:
        0 18px 45px rgba(16,45,32,.16);

    backdrop-filter:blur(10px);
}

.asp-image-badge strong{
    display:block;

    margin-bottom:.4rem;

    color:#163d2a;

    font-size:.95rem;
}

.asp-image-badge span{
    color:#60766a;

    font-size:.82rem;
    line-height:1.7;
}


/* TEKS */

.asp-eyebrow{
    display:flex;
    align-items:center;
    gap:10px;

    margin-bottom:1rem;

    color:#2f8a52;

    font-size:.76rem;
    font-weight:700;

    letter-spacing:.14em;
    text-transform:uppercase;
}

.asp-eyebrow::before{
    content:'';

    width:25px;
    height:2px;

    background:#2f8a52;

    border-radius:999px;
}

.asp-intro-title{
    margin:0 0 1.8rem;

    color:#102d20;

    font-size:clamp(2.3rem,4.5vw,4rem);
    font-weight:800;

    line-height:1.08;
    letter-spacing:-.045em;
}

.asp-intro-title span{
    color:#2f8a52;
}

.asp-text{
    margin:0 0 1.3rem;

    color:#4d6659;

    font-size:1rem;
    line-height:1.95;
}


/* =========================================================
   FOKUS PROGRAM
========================================================= */

.asp-focus{
    padding:6rem 0;

    background:#f4f8f5;
}

.asp-section-head{
    max-width:720px;

    margin:0 auto 3.5rem;

    text-align:center;
}

.asp-section-label{
    display:inline-block;

    margin-bottom:1rem;

    color:#2f8a52;

    font-size:.76rem;
    font-weight:700;

    letter-spacing:.15em;
    text-transform:uppercase;
}

.asp-section-title{
    margin:0 0 1.2rem;

    color:#102d20;

    font-size:clamp(2.2rem,4vw,3.6rem);
    font-weight:800;

    line-height:1.15;
    letter-spacing:-.04em;
}

.asp-section-description{
    margin:0;

    color:#60766a;

    font-size:1rem;
    line-height:1.85;
}


/* GRID FOKUS */

.asp-focus-grid{
    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;
}

.asp-focus-card{
    padding:2.2rem;

    background:#ffffff;

    border:1px solid #dce9e0;
    border-radius:22px;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.asp-focus-card:hover{
    transform:translateY(-6px);

    border-color:#a8d5b8;

    box-shadow:
        0 18px 45px rgba(27,67,50,.10);
}

.asp-focus-number{
    width:48px;
    height:48px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:1.5rem;

    border-radius:14px;

    background:#d6efe0;

    color:#247447;

    font-size:.85rem;
    font-weight:800;
}

.asp-focus-card h3{
    margin:0 0 .9rem;

    color:#102d20;

    font-size:1.25rem;
    font-weight:700;
}

.asp-focus-card p{
    margin:0;

    color:#60766a;

    font-size:.92rem;
    line-height:1.8;
}


/* =========================================================
   METODE KEGIATAN
========================================================= */

.asp-activity{
    padding:6rem 0;

    background:#ffffff;
}

.asp-activity-grid{
    display:grid;

    grid-template-columns:1fr 1fr;

    gap:5rem;
    align-items:center;
}

.asp-activity-list{
    display:flex;
    flex-direction:column;

    gap:14px;

    margin-top:2rem;
}

.asp-activity-item{
    display:flex;
    align-items:flex-start;

    gap:1rem;

    padding:1.25rem;

    background:#f7faf8;

    border:1px solid #e1ebe5;
    border-radius:18px;
}

.asp-activity-icon{
    width:44px;
    height:44px;

    flex-shrink:0;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:12px;

    background:#d6efe0;

    color:#247447;

    font-size:1.15rem;
}

.asp-activity-item h4{
    margin:0 0 .35rem;

    color:#102d20;

    font-size:1rem;
    font-weight:700;
}

.asp-activity-item p{
    margin:0;

    color:#60766a;

    font-size:.87rem;
    line-height:1.7;
}


/* FOTO KEGIATAN */

.asp-activity-image{
    min-height:580px;

    overflow:hidden;

    border-radius:30px;

    background:#dcefe3;
}

.asp-activity-image img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;
    object-position:center;
}


/* =========================================================
   CTA
========================================================= */

.asp-cta{
    padding:6rem 2rem;

    background:#102d20;

    text-align:center;
}

.asp-cta-inner{
    max-width:760px;

    margin:0 auto;
}

.asp-cta-label{
    display:block;

    margin-bottom:1rem;

    color:#8ee0aa;

    font-size:.76rem;
    font-weight:700;

    letter-spacing:.15em;
    text-transform:uppercase;
}

.asp-cta h2{
    margin:0 0 1.3rem;

    color:#ffffff;

    font-size:clamp(2.2rem,4vw,3.8rem);
    font-weight:800;

    line-height:1.15;
    letter-spacing:-.04em;
}

.asp-cta p{
    max-width:650px;

    margin:0 auto;

    color:rgba(255,255,255,.68);

    font-size:1rem;
    line-height:1.85;
}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:900px){

    .asp-intro-grid,
    .asp-activity-grid{
        grid-template-columns:1fr;

        gap:3rem;
    }

    .asp-focus-grid{
        grid-template-columns:1fr 1fr;
    }

    .asp-intro-image{
        min-height:500px;
    }

    .asp-activity-image{
        min-height:480px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:600px){

    .asp-hero{
        min-height:470px;
    }

    .asp-hero-container{
        padding:0 1.25rem 3.2rem;
    }

    .asp-hero h1{
        font-size:clamp(2.7rem,13vw,4rem);

        letter-spacing:-.045em;
    }

    .asp-hero-description{
        font-size:.92rem;
        line-height:1.75;
    }


    .asp-container{
        padding:0 1.2rem;
    }

    .asp-intro,
    .asp-focus,
    .asp-activity{
        padding:4rem 0;
    }

    .asp-intro-grid,
    .asp-activity-grid{
        gap:2.5rem;
    }


    .asp-intro-image{
        min-height:420px;

        border-radius:22px;
    }

    .asp-image-badge{
        left:14px;
        right:14px;
        bottom:14px;

        padding:1rem 1.1rem;

        border-radius:15px;
    }


    .asp-intro-title{
        font-size:2.25rem;
    }

    .asp-text{
        font-size:.95rem;
        line-height:1.85;
    }


    .asp-focus-grid{
        grid-template-columns:1fr;
    }

    .asp-focus-card{
        padding:1.7rem;
    }


    .asp-activity-image{
        min-height:420px;

        border-radius:22px;
    }


    .asp-cta{
        padding:4.5rem 1.2rem;
    }
}
/* =========================================================
   ASP - BAGIAN TULISAN SEDERHANA
========================================================= */

.asp-focus-simple{
    padding:6rem 0;
    background:#f4f8f5;
}

.asp-simple-content{
    max-width:1050px;
    margin:0 auto;
    text-align:center;
}

.asp-simple-content .asp-section-title{
    max-width:900px;
    margin-left:auto;
    margin-right:auto;
}

.asp-simple-divider{
    width:58px;
    height:3px;

    margin:1.7rem auto 2rem;

    border-radius:999px;
    background:#2f8a52;
}

.asp-simple-lead{
    margin:0 0 2.2rem;

    color:#102d20;

    font-size:1.25rem;
    font-weight:700;

    line-height:1.5;
    letter-spacing:.03em;
}

.asp-simple-text{
    max-width:1050px;

    margin:0 auto 1.3rem;

    color:#4d6659;

    font-size:1rem;
    line-height:1.95;

    text-align:left;
}

.asp-simple-text:last-child{
    margin-bottom:0;
}


/* =========================================================
   ASP - KEGIATAN TEKS + FOTO
========================================================= */

.asp-activity-simple{
    padding:7rem 0 6rem;
    background:#ffffff;
}

.asp-activity-simple-grid{
    display:grid;
    grid-template-columns:minmax(0, 1fr) minmax(0, 1fr);

    gap:5rem;
    align-items:center;
}

.asp-activity-simple-content{
    min-width:0;
}

/* FOTO */
.asp-activity-simple-image{
    width:100%;
    height:600px;

    overflow:hidden;

    border-radius:30px;

    background:#dcefe3;
}

.asp-activity-simple-image img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;

    /* fokus foto sedikit ke atas */
    object-position:center 35%;
}


/* TABLET */
@media(max-width:900px){

    .asp-activity-simple{
        padding:5rem 0;
    }

    .asp-activity-simple-grid{
        grid-template-columns:1fr;
        gap:3rem;
    }

    .asp-activity-simple-image{
        height:480px;
    }
}


/* MOBILE */
@media(max-width:600px){

    .asp-focus-simple,
    .asp-activity-simple{
        padding:4rem 0;
    }

    .asp-simple-content{
        text-align:center;
    }

    .asp-simple-lead{
        font-size:1.05rem;
        line-height:1.55;
        margin-bottom:1.7rem;
    }

    .asp-simple-text{
        font-size:.95rem;
        line-height:1.85;
        text-align:left;
    }

    .asp-activity-simple-grid{
        gap:2.5rem;
    }

    .asp-activity-simple-image{
    height:400px;
    border-radius:22px;
}
}

</style>


<div class="asp-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="asp-hero">

        <div class="asp-hero-container">

            <div class="asp-hero-label">
                Program Edukasi Konservasi
            </div>

            <h1>
                After School
                <span>Program</span>
            </h1>

            <p class="asp-hero-description">
                Program pendidikan dan penyadartahuan yang melibatkan
                anak-anak dan remaja setelah jam sekolah untuk
                meningkatkan kepedulian terhadap lingkungan,
                konservasi, dan satwa liar.
            </p>

        </div>

    </section>


    {{-- =====================================================
         APA ITU ASP
    ====================================================== --}}
    <section class="asp-intro">

        <div class="asp-container">

            <div class="asp-intro-grid">

                {{-- FOTO --}}
                <div class="asp-intro-image">

                    <img
                    src="{{ asset('images/asp/kegiatan-asp.jpg') }}"
                    alt="Kegiatan After School Program"
                        >

                    <div class="asp-image-badge">

                        <strong>
                            Belajar Setelah Sekolah
                        </strong>

                        <span>
                            Ruang pembelajaran kreatif untuk membangun
                            kepedulian generasi muda terhadap alam.
                        </span>

                    </div>

                </div>


                {{-- TEKS --}}
                <div>

                    <div class="asp-eyebrow">
                        Mengenal Program
                    </div>

                    <h2 class="asp-intro-title">
                        Apa Itu
                        <span>After School Program?</span>
                    </h2>

                    <p class="asp-text">
                        After School Program (ASP) merupakan program
                        pendidikan dan penyadartahuan yang melibatkan
                        anak-anak dan remaja setelah jam sekolah.
                        Program ini bertujuan meningkatkan pemahaman
                        mengenai konservasi lingkungan, satwa liar,
                        khususnya orangutan, serta pentingnya menjaga
                        keberlanjutan ekosistem.
                    </p>

                    <p class="asp-text">
                        Melalui kegiatan pembelajaran yang kreatif dan
                        partisipatif, peserta memperoleh pemahaman
                        mengenai dampak perburuan dan pemeliharaan
                        satwa liar sekaligus membangun kepedulian
                        terhadap pelestarian alam sejak usia dini.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
     FOKUS PROGRAM - TULISAN SAJA
====================================================== --}}
<section class="asp-focus asp-focus-simple">

    <div class="asp-container">

        <div class="asp-simple-content">

            <span class="asp-section-label">
                Fokus Pembelajaran
            </span>

            <h2 class="asp-section-title">
                Belajar, Berkarya, dan Peduli Lingkungan
            </h2>

            <div class="asp-simple-divider"></div>

            <p class="asp-simple-lead">
                PEMBELAJARAN KONSERVASI UNTUK GENERASI MUDA
            </p>

            <p class="asp-simple-text">
                Kegiatan After School Program dirancang untuk
                mengembangkan pengetahuan, kreativitas, dan kepedulian
                generasi muda melalui pendekatan pembelajaran yang
                menyenangkan dan kontekstual. Peserta tidak hanya
                memperoleh pengetahuan mengenai lingkungan dan
                konservasi, tetapi juga diberikan ruang untuk
                mengembangkan kemampuan diri melalui berbagai
                kegiatan kreatif dan kolaboratif.
            </p>

            <p class="asp-simple-text">
                Pembelajaran dalam program ini mencakup pengenalan
                terhadap pentingnya menjaga lingkungan, satwa liar,
                dan keberlanjutan ekosistem hutan Kalimantan Barat.
                Selain itu, seni pertunjukan dan budaya lokal
                digunakan sebagai media pembelajaran untuk membangun
                karakter, kreativitas, kepercayaan diri, serta
                kepedulian generasi muda terhadap lingkungan di
                sekitarnya.
            </p>

            <p class="asp-simple-text">
                Melalui proses pembelajaran tersebut, After School
                Program diharapkan dapat mendorong tumbuhnya generasi
                muda yang memiliki pengetahuan, kemampuan
                berkomunikasi, semangat bekerja sama, serta kesadaran
                untuk berperan aktif dalam menjaga lingkungan dan
                keberlanjutan kehidupan.
            </p>

        </div>

    </div>

</section>


    {{-- =====================================================
     BENTUK KEGIATAN - TEKS DAN FOTO
====================================================== --}}
<section class="asp-activity asp-activity-simple">

    <div class="asp-container">

        <div class="asp-activity-simple-grid">

            <div class="asp-activity-simple-content">

                <div class="asp-eyebrow">
                    Bentuk Kegiatan
                </div>

                <h2 class="asp-intro-title">
                    Pembelajaran yang
                    <span>Aktif dan Kreatif</span>
                </h2>

                <p class="asp-text">
                    After School Program menggunakan pendekatan
                    pembelajaran yang mendorong peserta untuk terlibat
                    secara langsung dalam berbagai kegiatan edukatif,
                    kreatif, dan kolaboratif. Proses pembelajaran
                    dilakukan dengan cara yang menyenangkan agar
                    anak-anak dan remaja dapat memahami isu lingkungan
                    melalui pengalaman yang dekat dengan kehidupan
                    mereka sehari-hari.
                </p>

                <p class="asp-text">
                    Kegiatan yang dilaksanakan mencakup edukasi
                    lingkungan, pengenalan habitat dan satwa liar,
                    pengembangan seni dan kreativitas, serta aktivitas
                    kelompok yang membangun kemampuan bekerja sama
                    dan berkomunikasi. Seni pertunjukan dan budaya
                    lokal juga menjadi bagian dari proses pembelajaran
                    untuk memperkuat karakter serta identitas generasi
                    muda.
                </p>

                <p class="asp-text">
                    Melalui keterlibatan aktif dalam setiap kegiatan,
                    peserta diharapkan mampu mengembangkan kreativitas,
                    kepercayaan diri, kemampuan berkolaborasi, dan
                    kepedulian terhadap lingkungan sebagai bagian dari
                    kehidupan mereka.
                </p>

            </div>

            <div class="asp-activity-simple-image">

                <img
                src="{{ asset('images/asp/kreativitas-asp.jpg') }}"
                alt="Kegiatan kreatif After School Program"
                >

            </div>

        </div>

    </div>

</section>


    {{-- =====================================================
         PENUTUP
    ====================================================== --}}
    <section class="asp-cta">

        <div class="asp-cta-inner">

            <span class="asp-cta-label">
                Generasi Muda dan Konservasi
            </span>

            <h2>
                Menumbuhkan Kepedulian dari Ruang Belajar
            </h2>

            <p>
                After School Program menjadi ruang bagi generasi
                muda untuk belajar, berkarya, mengembangkan
                kapasitas diri, dan membangun kepedulian terhadap
                lingkungan serta keberlanjutan kehidupan.
            </p>

        </div>

    </section>

</div>

@endsection
