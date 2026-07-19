@extends('layouts.frontend')

@section('title', 'Tentang Zwageri Generation')

@section('content')

@include('partials.navbar')

<style>
/* =========================================================
   HALAMAN TENTANG ZWAGERI GENERATION
========================================================= */

.tentang-page{
    background:#ffffff;
    color:#102d20;
}

/* HERO */
.tentang-hero{
    position:relative;
    min-height:560px;
    display:flex;
    align-items:flex-end;
    overflow:hidden;

    background:
        linear-gradient(
            90deg,
            rgba(8,43,29,.94) 0%,
            rgba(13,70,47,.80) 48%,
            rgba(13,70,47,.35) 100%
        ),
        url('{{ asset('images/tentang/hero-zwageri.jpeg') }}');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

.tentang-hero-inner{
    width:100%;
    max-width:1200px;
    margin:0 auto;
    padding:0 1.5rem 4.8rem;
}

.tentang-hero-label{
    display:inline-flex;
    align-items:center;
    gap:9px;

    margin-bottom:1.2rem;

    color:#aee4c0;

    font-size:.78rem;
    font-weight:700;
    letter-spacing:1.8px;
    text-transform:uppercase;
}

.tentang-hero-label::before{
    content:'';
    width:24px;
    height:2px;
    border-radius:999px;
    background:#72c994;
}

.tentang-hero h1{
    max-width:900px;
    margin:0 0 1.4rem;

    color:#ffffff;

    font-size:clamp(3rem,7vw,6rem);
    font-weight:800;
    line-height:1;
    letter-spacing:-3px;
}

.tentang-hero h1 span{
    color:#72c994;
}

.tentang-hero-desc{
    max-width:680px;
    margin:0;

    color:rgba(255,255,255,.72);

    font-size:1.05rem;
    line-height:1.85;
}


/* COMMON */
.tentang-container{
    width:100%;
    max-width:1180px;
    margin:0 auto;
    padding:0 2rem;
}

.tentang-section{
    padding:6rem 0;
}

.tentang-eyebrow{
    display:flex;
    align-items:center;
    gap:9px;

    margin-bottom:.9rem;

    color:#2f8a52;

    font-size:.76rem;
    font-weight:700;
    letter-spacing:1.7px;
    text-transform:uppercase;
}

.tentang-eyebrow::before{
    content:'';
    width:24px;
    height:2px;
    border-radius:999px;
    background:#2f8a52;
}

.tentang-title{
    margin:0 0 1.5rem;

    color:#102d20;

    font-size:clamp(2.1rem,4vw,3.5rem);
    font-weight:700;
    line-height:1.15;
    letter-spacing:-1.5px;
}

.tentang-title span{
    color:#2f8a52;
}

.tentang-prose{
    margin:0 0 1.2rem;

    color:#4f675b;

    font-size:1rem;
    line-height:1.95;
}


/* APA ITU ZWAGERI */
.zwageri-intro{
    background:#ffffff;
}

.zwageri-intro-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:4.5rem;
    align-items:center;
}

.zwageri-intro-image{
    position:relative;
    min-height:520px;

    overflow:hidden;

    border-radius:26px;

    background:#d6efe0;
}

.zwageri-intro-image img{
    width:100%;
    height:100%;
    position:absolute;
    inset:0;

    object-fit:cover;
    object-position:center;

    display:block;
}

.zwageri-intro-badge{
    position:absolute;
    left:1.2rem;
    bottom:1.2rem;

    max-width:280px;

    padding:1rem 1.2rem;

    background:rgba(255,255,255,.94);
    backdrop-filter:blur(12px);

    border-radius:16px;

    box-shadow:0 12px 35px rgba(14,35,24,.16);
}

.zwageri-intro-badge strong{
    display:block;
    margin-bottom:.25rem;

    color:#1b4332;

    font-size:.9rem;
}

.zwageri-intro-badge span{
    color:#6b7f74;

    font-size:.78rem;
    line-height:1.55;
}


/* LATAR BELAKANG */
.zwageri-background{
    background:#f4f8f5;
}

.background-grid{
    display:grid;
    grid-template-columns:.85fr 1.15fr;
    gap:4rem;
    align-items:start;
}

.background-sticky{
    position:sticky;
    top:110px;
}

.background-note{
    margin-top:1.8rem;
    padding:1.3rem 1.4rem;

    background:#dff1e6;

    border-left:4px solid #2f8a52;
    border-radius:0 16px 16px 0;

    color:#315744;

    font-size:.92rem;
    line-height:1.8;
}

.background-content{
    padding:2.2rem;

    background:#ffffff;

    border:1px solid #dce9e0;
    border-radius:24px;

    box-shadow:0 14px 40px rgba(27,67,50,.06);
}


/* VISI MISI */
.visi-misi-section{
    background:#ffffff;
}

.visi-misi-heading{
    max-width:720px;
    margin:0 auto 3rem;
    text-align:center;
}

.visi-misi-heading .tentang-eyebrow{
    justify-content:center;
}

.visi-misi-grid{
    display:grid;
    grid-template-columns:.85fr 1.15fr;
    gap:20px;
    align-items:stretch;
}

.visi-card,
.misi-card{
    border-radius:24px;
}

.visi-card{
    position:relative;
    overflow:hidden;

    padding:2.5rem;

    background:
        linear-gradient(
            135deg,
            #102d20 0%,
            #1b4332 55%,
            #2d6a4f 100%
        );

    color:#ffffff;
}

.visi-card::after{
    content:'';
    position:absolute;
    width:220px;
    height:220px;
    right:-80px;
    bottom:-90px;

    border-radius:50%;

    background:rgba(114,201,148,.12);
}

.vm-icon{
    width:54px;
    height:54px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:1.5rem;

    border-radius:16px;

    background:rgba(255,255,255,.10);
    border:1px solid rgba(255,255,255,.14);

    color:#aee4c0;

    font-size:1.4rem;
}

.vm-small{
    display:block;
    margin-bottom:.7rem;

    color:#aee4c0;

    font-size:.72rem;
    font-weight:700;
    letter-spacing:1.8px;
    text-transform:uppercase;
}

.visi-card h3{
    position:relative;
    z-index:1;

    margin:0 0 1rem;

    color:#ffffff;

    font-size:1.8rem;
    line-height:1.25;
}

.visi-card p{
    position:relative;
    z-index:1;

    margin:0;

    color:rgba(255,255,255,.72);

    font-size:1rem;
    line-height:1.9;
}

.misi-card{
    padding:2.2rem;

    background:#f7faf8;

    border:1px solid #dce9e0;
}

.misi-card h3{
    margin:0 0 1.5rem;

    color:#102d20;

    font-size:1.65rem;
}

.misi-list{
    display:grid;
    gap:12px;
}

.misi-item{
    display:flex;
    align-items:flex-start;
    gap:12px;

    padding:1rem 1.1rem;

    background:#ffffff;

    border:1px solid #e1ece5;
    border-radius:15px;
}

.misi-number{
    width:30px;
    height:30px;

    flex-shrink:0;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:9px;

    background:#d6efe0;

    color:#276b40;

    font-size:.75rem;
    font-weight:800;
}

.misi-item p{
    margin:0;

    color:#52685d;

    font-size:.9rem;
    line-height:1.75;
}


/* DIVISI EDUKASI */
.divisi-section{
    background:#f4f8f5;
}

.divisi-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:4.5rem;
    align-items:center;
}

.divisi-image{
    min-height:500px;

    overflow:hidden;

    border-radius:26px;

    background:#d6efe0;
}

.divisi-image img{
    width:100%;
    height:500px;

    display:block;

    object-fit:cover;
    object-position:center;
}

.divisi-tag{
    display:inline-flex;
    align-items:center;
    gap:8px;

    margin-top:1rem;
    padding:.6rem .9rem;

    background:#d6efe0;

    border-radius:999px;

    color:#276b40;

    font-size:.78rem;
    font-weight:700;
}


/* CTA LANDSCAPE */
.landscape-cta{
    padding:5rem 0;

    background:#ffffff;
}

.landscape-cta-box{
    position:relative;
    overflow:hidden;

    padding:3.5rem;

    border-radius:28px;

    background:
        linear-gradient(
            135deg,
            #102d20 0%,
            #1e4a2e 55%,
            #276b40 100%
        );
}

.landscape-cta-box::after{
    content:'';
    position:absolute;

    width:300px;
    height:300px;

    right:-100px;
    top:-120px;

    border-radius:50%;

    background:rgba(114,201,148,.10);
}

.landscape-cta-content{
    position:relative;
    z-index:1;

    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:2rem;
}

.landscape-cta-text{
    max-width:700px;
}

.landscape-cta-label{
    display:block;
    margin-bottom:.7rem;

    color:#aee4c0;

    font-size:.72rem;
    font-weight:700;
    letter-spacing:1.7px;
    text-transform:uppercase;
}

.landscape-cta h2{
    margin:0 0 .8rem;

    color:#ffffff;

    font-size:clamp(2rem,4vw,3.2rem);
    line-height:1.15;
}

.landscape-cta p{
    margin:0;

    color:rgba(255,255,255,.68);

    font-size:.95rem;
    line-height:1.8;
}

.landscape-cta-button{
    flex-shrink:0;

    display:inline-flex;
    align-items:center;
    gap:9px;

    padding:.9rem 1.3rem;

    border-radius:12px;

    background:#ffffff;

    color:#1b4332;

    font-size:.88rem;
    font-weight:800;

    text-decoration:none;

    transition:all .25s ease;
}

.landscape-cta-button:hover{
    transform:translateY(-3px);

    color:#1b4332;

    box-shadow:0 12px 30px rgba(0,0,0,.16);
}


/* RESPONSIVE */
@media(max-width:900px){

    .zwageri-intro-grid,
    .background-grid,
    .visi-misi-grid,
    .divisi-grid{
        grid-template-columns:1fr;
        gap:2.5rem;
    }

    .background-sticky{
        position:static;
    }

    .zwageri-intro-image{
        min-height:420px;
    }

    .divisi-image,
    .divisi-image img{
        min-height:420px;
        height:420px;
    }

    .landscape-cta-content{
        flex-direction:column;
        align-items:flex-start;
    }
}

@media(max-width:600px){

    .tentang-hero{
        min-height:500px;
        background-position:center;
    }

    .tentang-hero-inner{
        padding:0 1.2rem 3.2rem;
    }

    .tentang-hero h1{
        font-size:clamp(2.6rem,13vw,4rem);
        letter-spacing:-2px;
    }

    .tentang-hero-desc{
        font-size:.95rem;
        line-height:1.75;
    }

    .tentang-container{
        padding:0 1.2rem;
    }

    .tentang-section{
        padding:4rem 0;
    }

    .tentang-title{
        font-size:2rem;
        letter-spacing:-.7px;
    }

    .tentang-prose{
        font-size:.95rem;
        line-height:1.85;
    }

    .zwageri-intro-image{
        min-height:340px;
        border-radius:20px;
    }

    .zwageri-intro-badge{
        left:.8rem;
        right:.8rem;
        bottom:.8rem;
        max-width:none;
    }

    .background-content{
        padding:1.4rem;
        border-radius:18px;
    }

    .visi-card,
    .misi-card{
        padding:1.5rem;
        border-radius:20px;
    }

    .misi-item{
        padding:.9rem;
    }

    .divisi-image,
    .divisi-image img{
        min-height:340px;
        height:340px;
        border-radius:20px;
    }

    .landscape-cta{
        padding:3.5rem 0;
    }

    .landscape-cta-box{
        padding:2rem 1.4rem;
        border-radius:22px;
    }

    .landscape-cta-button{
        width:100%;
        justify-content:center;
    }
}
</style>


<div class="tentang-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="tentang-hero">

        <div class="tentang-hero-inner">

            <div class="tentang-hero-label">
                Mengenal Lebih Dekat
            </div>

            <h1>
                Zwageri <span>Generation</span>
            </h1>

            <p class="tentang-hero-desc">
                Generasi muda peduli konservasi, budaya, dan lingkungan
                yang tumbuh sebagai ruang belajar, berkarya, dan beraksi
                bersama Yayasan Inisiasi Alam Rehabilitasi Indonesia.
            </p>

        </div>

    </section>


    {{-- =====================================================
         APA ITU ZWAGERI GENERATION
    ====================================================== --}}
    <section class="tentang-section zwageri-intro">

        <div class="tentang-container">

            <div class="zwageri-intro-grid">

                <div class="zwageri-intro-image">

                    <img
                        src="{{ asset('images/tentang/tentang-zwageri.jpeg') }}"
                        alt="Komunitas Zwageri Generation"
                    >

                    <div class="zwageri-intro-badge">
                        <strong>Komunitas Binaan YIARI</strong>
                        <span>
                            Ruang pengembangan karakter, kreativitas,
                            dan kepemimpinan generasi muda.
                        </span>
                    </div>

                </div>


                <div>

                    <div class="tentang-eyebrow">
                        Tentang Komunitas
                    </div>

                    <h2 class="tentang-title">
                        Apa Itu <span>Zwageri Generation?</span>
                    </h2>

                    <p class="tentang-prose">
                        Zwageri Generation merupakan komunitas binaan
                        Yayasan Inisiasi Alam Rehabilitasi Indonesia (YIARI)
                        yang menjadi wadah pengembangan karakter, kreativitas,
                        serta kepemimpinan bagi anak-anak usia sekolah dan
                        remaja di wilayah-wilayah yang berbatasan dengan
                        kawasan hutan di Kabupaten Ketapang, Kalimantan Barat.
                    </p>

                    <p class="tentang-prose">
                        Komunitas ini dibentuk sebagai ruang belajar, berkarya,
                        dan beraksi bagi generasi muda agar memiliki kepedulian
                        terhadap konservasi satwa liar, pelestarian habitat,
                        serta lingkungan hidup melalui pendekatan edukasi,
                        penyadartahuan, seni pertunjukan, dan budaya lokal.
                    </p>

                    <p class="tentang-prose">
                        Pembinaan tidak hanya berfokus pada peningkatan
                        pengetahuan konservasi, tetapi juga mengembangkan
                        potensi diri, kreativitas, kepercayaan diri,
                        kemampuan berkomunikasi, kepemimpinan, serta
                        kecintaan terhadap budaya daerah.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         LATAR BELAKANG
    ====================================================== --}}
    <section class="tentang-section zwageri-background">

        <div class="tentang-container">

            <div class="background-grid">

                <div class="background-sticky">

                    <div class="tentang-eyebrow">
                        Latar Belakang
                    </div>

                    <h2 class="tentang-title">
                        Mengapa Zwageri <span>Dibentuk?</span>
                    </h2>

                    <div class="background-note">
                        Generasi muda memiliki peran strategis sebagai
                        penerus yang akan menentukan keberlanjutan
                        sumber daya alam di masa depan.
                    </div>

                </div>


                <div class="background-content">

                    <p class="tentang-prose">
                        Kabupaten Ketapang memiliki kekayaan keanekaragaman
                        hayati yang tinggi sekaligus menghadapi berbagai
                        tantangan terhadap kelestarian hutan dan satwa liar
                        akibat aktivitas manusia. Upaya konservasi tidak hanya
                        membutuhkan perlindungan habitat, tetapi juga perubahan
                        perilaku masyarakat yang dimulai sejak usia dini.
                    </p>

                    <p class="tentang-prose">
                        Di sisi lain, ruang pengembangan diri yang
                        mengintegrasikan pendidikan karakter, konservasi,
                        dan pelestarian budaya masih terbatas. Kondisi tersebut
                        menjadi salah satu dasar pembentukan Zwageri Generation.
                    </p>

                    <p class="tentang-prose">
                        YIARI membentuk Zwageri Generation sebagai media
                        pembelajaran yang memadukan edukasi konservasi dengan
                        seni dan budaya lokal. Pendekatan ini diharapkan mampu
                        menciptakan proses belajar yang menyenangkan, relevan
                        dengan kehidupan masyarakat, serta menumbuhkan rasa
                        memiliki terhadap lingkungan dan budaya daerah.
                    </p>

                    <p class="tentang-prose" style="margin-bottom:0;">
                        Melalui berbagai kegiatan kreatif, anak-anak dan remaja
                        didorong menjadi generasi yang produktif, percaya diri,
                        serta mampu menjadi pelopor perubahan perilaku positif
                        di lingkungan masing-masing.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         VISI MISI
    ====================================================== --}}
    <section class="tentang-section visi-misi-section">

        <div class="tentang-container">

            <div class="visi-misi-heading">

                <div class="tentang-eyebrow">
                    Arah dan Tujuan
                </div>

                <h2 class="tentang-title">
                    Visi & <span>Misi</span>
                </h2>

                <p class="tentang-prose">
                    Landasan pengembangan komunitas dalam membentuk
                    generasi muda yang kreatif, berkarakter, berbudaya,
                    dan memiliki kepedulian terhadap konservasi.
                </p>

            </div>


            <div class="visi-misi-grid">

                {{-- VISI --}}
                <div class="visi-card">

                    <span class="vm-small">
                        Visi
                    </span>

                    <h3>
                        Generasi Muda untuk Masa Depan Berkelanjutan
                    </h3>

                    <p>
                        Menjadi komunitas generasi muda yang kreatif,
                        berkarakter, berbudaya, dan berwawasan konservasi
                        dalam mewujudkan masyarakat yang peduli terhadap
                        kelestarian satwa liar, habitat, dan lingkungan hidup.
                    </p>

                </div>


                {{-- MISI --}}
                <div class="misi-card">

                    <span class="vm-small">
                        Misi
                    </span>

                    <h3>
                        Langkah yang Kami Jalankan
                    </h3>

                    <div class="misi-list">

                        <div class="misi-item">
                            <div class="misi-number">01</div>
                            <p>
                                Menanamkan nilai-nilai konservasi dan kepedulian
                                terhadap lingkungan hidup sejak usia dini melalui
                                kegiatan edukasi dan penyadartahuan.
                            </p>
                        </div>

                        <div class="misi-item">
                            <div class="misi-number">02</div>
                            <p>
                                Mengembangkan potensi anak dan remaja melalui
                                seni pertunjukan, budaya lokal, dan kegiatan
                                kreatif sebagai media pembelajaran konservasi.
                            </p>
                        </div>

                        <div class="misi-item">
                            <div class="misi-number">03</div>
                            <p>
                                Membangun karakter generasi muda yang percaya diri,
                                bertanggung jawab, disiplin, serta memiliki
                                jiwa kepemimpinan.
                            </p>
                        </div>

                        <div class="misi-item">
                            <div class="misi-number">04</div>
                            <p>
                                Mendorong partisipasi aktif generasi muda dalam
                                aksi nyata pelestarian lingkungan dan budaya
                                di tingkat desa.
                            </p>
                        </div>

                        <div class="misi-item">
                            <div class="misi-number">05</div>
                            <p>
                                Menjadikan seni dan budaya lokal sebagai sarana
                                pelestarian identitas budaya sekaligus media
                                komunikasi konservasi kepada masyarakat.
                            </p>
                        </div>

                        <div class="misi-item">
                            <div class="misi-number">06</div>
                            <p>
                                Membentuk jejaring generasi muda yang mampu
                                menjadi agen perubahan bagi pembangunan
                                berkelanjutan di Kabupaten Ketapang.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         BAGIAN DARI DIVISI EDUKASI YIARI
    ====================================================== --}}
    <section class="tentang-section divisi-section">

        <div class="tentang-container">

            <div class="divisi-grid">

                <div>

                    <div class="tentang-eyebrow">
                        Bagian dari YIARI
                    </div>

                    <h2 class="tentang-title">
                        Di Bawah <span>Divisi Edukasi YIARI</span>
                    </h2>

                    <p class="tentang-prose">
                        Zwageri Generation merupakan salah satu program
                        pembinaan generasi muda yang berada di bawah
                        Divisi Edukasi Yayasan Inisiasi Alam Rehabilitasi
                        Indonesia (YIARI).
                    </p>

                    <p class="tentang-prose">
                        Sebagai bagian dari Divisi Edukasi, Zwageri Generation
                        berperan sebagai media implementasi berbagai program
                        pendidikan konservasi yang bertujuan meningkatkan
                        pengetahuan, sikap, dan perilaku masyarakat,
                        khususnya anak-anak dan remaja, terhadap pelestarian
                        satwa liar dan habitatnya.
                    </p>

                    <p class="tentang-prose">
                        Pendekatan yang diterapkan tidak hanya berfokus pada
                        transfer pengetahuan, tetapi juga pada pembentukan
                        karakter dan perubahan perilaku melalui pengalaman
                        belajar yang partisipatif, kreatif, dan berbasis
                        budaya lokal.
                    </p>

                    <p class="tentang-prose" style="margin-bottom:0;">
                        Melalui Zwageri Generation, Divisi Edukasi YIARI
                        memperkuat upaya konservasi berbasis masyarakat
                        dengan menyiapkan generasi muda sebagai agen perubahan
                        yang mampu menyebarluaskan nilai-nilai konservasi,
                        melestarikan budaya lokal, serta menginspirasi
                        masyarakat untuk hidup berdampingan secara harmonis
                        dengan alam.
                    </p>

                </div>


                <div class="divisi-image">

                    <img
                    src="{{ asset('images/tentang/divisi-edukasi.jpeg') }}"
                    alt="Kegiatan Divisi Edukasi YIARI dan Zwageri Generation"
                        >

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         CTA LANDSCAPE
    ====================================================== --}}
    <section class="landscape-cta">

        <div class="tentang-container">

            <div class="landscape-cta-box">

                <div class="landscape-cta-content">

                    <div class="landscape-cta-text">

                        <span class="landscape-cta-label">
                            Jangkauan Komunitas
                        </span>

                        <h2>
                            Kenali Landscape Binaan Zwageri
                        </h2>

                        <p>
                            Jelajahi wilayah jangkauan komunitas dan
                            kenali lebih dekat landscape tempat generasi muda
                            belajar, berkarya, serta membangun kepedulian
                            terhadap lingkungan.
                        </p>

                    </div>

                    <a
                        href="{{ route('landscape.index') }}"
                        class="landscape-cta-button"
                    >
                        Lihat Landscape
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
