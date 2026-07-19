<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zwageri Generation — YIARI Ketapang</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
<style>
:root{
  --green-900:#0e2318;
  --green-800:#163320;
  --green-700:#1e4a2e;
  --green-600:#276b40;
  --green-500:#2f8a52;
  --green-400:#3dab69;
  --green-300:#72c994;
  --green-200:#aee4c0;
  --green-100:#d6f1e2;
  --green-50:#edf8f2;
  --white:#ffffff;
  --gray-50:#f8faf9;
  --gray-100:#eef2f0;
  --gray-200:#d8e4dc;
  --gray-300:#b0c8b8;
  --gray-400:#7fa090;
  --gray-500:#4d7060;
  --gray-600:#344e42;
  --text-dark:#0e2318;
  --text-mid:#3a5445;
  --text-light:#6b8c7a;
  --nav-h:70px;
  --r:10px;
  --r-lg:18px;
  --r-xl:28px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:'Outfit',sans-serif;
  background:var(--white);
  color:var(--text-dark);
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
}



/* =========================================================
   HERO BERANDA — CLEAN & MODERN
========================================================= */

.hero{
    position:relative;

    height:100vh;
    min-height:650px;
    max-height:920px;
    overflow:hidden;
    background:#102d20;
}

/* SLIDE */
.slides-wrap{
    position:absolute;
    inset:0;
    z-index:0;
}

.slide{
    position:absolute;
    inset:0;

    opacity:0;

    overflow:hidden;

    transition:opacity .9s ease;
}

.slide.active{
    opacity:1;
}

.slide img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;
    object-position:center;
}

/* OVERLAY */
.slide-overlay{
    position:absolute;
    inset:0;

    background:
        linear-gradient(
            90deg,
            rgba(8,35,24,.92) 0%,
            rgba(11,48,31,.78) 42%,
            rgba(11,48,31,.38) 72%,
            rgba(11,48,31,.16) 100%
        ),
        linear-gradient(
            0deg,
            rgba(8,35,24,.48) 0%,
            transparent 42%
        );
}

/* CONTENT */
.hero-c{
    position:relative;
    z-index:2;

    width:100%;
    height:100%;

    max-width:1200px;

    margin:0 auto;
    padding:
        calc(var(--nav-h) + 2rem)
        2rem
        4rem;

    display:flex;
    align-items:center;
}

.hero-text{
    width:100%;
    max-width:720px;
}

/* LABEL */
.hero-sup{
    display:inline-flex;
    align-items:center;
    gap:10px;

    margin-bottom:1.4rem;

    color:#bce8ca;

    font-size:.76rem;
    font-weight:700;

    letter-spacing:.14em;
    text-transform:uppercase;
}

.hero-sup::before{
    content:'';

    width:28px;
    height:2px;

    background:#65cf8a;

    border-radius:999px;
}

.hero-dot{
    display:none;
}

/* TITLE */
.hero-h1{
    margin:0 0 1.5rem;

    color:#ffffff;

    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:clamp(3.2rem,6.8vw,6.2rem);
    font-weight:800;

    line-height:.98;
    letter-spacing:-.06em;
}

.hero-h1 em{
    color:rgba(255,255,255,.62);

    font-style:normal;
    font-weight:500;
}

.hero-h1 span{
    color:#83dca3;
}

/* DESCRIPTION */
.hero-desc{
    max-width:620px;

    margin:0 0 2rem;

    color:rgba(255,255,255,.74);

    font-size:1rem;
    line-height:1.85;
}

/* BUTTON */
.hero-btns{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

/* SLIDER ARROWS */
.slide-prev,
.slide-next{
    position:absolute;
    top:50%;
    z-index:4;

    width:46px;
    height:46px;

    display:flex;
    align-items:center;
    justify-content:center;

    transform:translateY(-50%);

    border:1px solid rgba(255,255,255,.28);
    border-radius:50%;

    background:rgba(255,255,255,.12);
    backdrop-filter:blur(10px);

    color:#ffffff;

    cursor:pointer;

    transition:
        background .25s ease,
        transform .25s ease;
}

.slide-prev{
    left:1.5rem;
}

.slide-next{
    right:1.5rem;
}

.slide-prev:hover,
.slide-next:hover{
    background:rgba(255,255,255,.24);

    transform:
        translateY(-50%)
        scale(1.06);
}

/* DOTS */
.slide-dots{
    position:absolute;

    left:50%;
    bottom:2rem;
    z-index:4;

    display:flex;
    gap:8px;

    transform:translateX(-50%);
}

.dot{
    width:8px;
    height:8px;

    padding:0;

    border:0;
    border-radius:999px;

    background:rgba(255,255,255,.38);

    cursor:pointer;

    transition:all .25s ease;
}

.dot.on{
    width:28px;

    background:#ffffff;
}

/* SCROLL HINT */
.scroll-hint{
    position:absolute;

    right:2rem;
    bottom:2rem;
    z-index:4;

    display:flex;
    align-items:center;
    gap:9px;

    color:rgba(255,255,255,.52);

    font-size:.65rem;
    font-weight:700;

    letter-spacing:.14em;
    text-transform:uppercase;
}

.scroll-line{
    position:relative;

    width:34px;
    height:1px;

    overflow:hidden;

    background:rgba(255,255,255,.28);
}

.scroll-line::after{
    content:'';

    position:absolute;
    inset:0;

    background:#ffffff;

    transform:translateX(-100%);

    animation:heroLine 2s ease-in-out infinite;
}

@keyframes heroLine{
    to{
        transform:translateX(100%);
    }
}

/* =========================================================
   TABLET
========================================================= */

@media(max-width:900px){

    .hero{
        min-height:620px;
    }

    .hero-c{
        padding:
            calc(var(--nav-h) + 2rem)
            4.5rem
            4rem;
    }

    .hero-text{
        max-width:650px;
    }

    .slide-prev{
        left:1rem;
    }

    .slide-next{
        right:1rem;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media(max-width:600px){

    .hero{
        height:100svh;
        min-height:620px;
        max-height:none;
    }

    .hero-c{
        padding:
            calc(var(--nav-h) + 2.5rem)
            1.25rem
            5rem;

        align-items:center;
    }

    .hero-text{
        max-width:100%;
    }

    .hero-h1{
        font-size:clamp(2.8rem,13vw,4.4rem);

        line-height:1.02;
        letter-spacing:-.055em;
    }

    .hero-desc{
        max-width:100%;

        font-size:.92rem;
        line-height:1.75;
    }

    .slide-prev,
    .slide-next{
        display:none;
    }

    .scroll-hint{
        display:none;
    }

    .slide-dots{
        bottom:1.5rem;
    }
}

/* ── SECTION COMMON ── */
.section{padding:5rem 0}
.wrap{max-width:1200px;margin:0 auto;padding:0 1.5rem}
.eyebrow{
  font-size:.64rem;font-weight:700;letter-spacing:2.8px;text-transform:uppercase;
  color:var(--green-500);display:flex;align-items:center;gap:9px;margin-bottom:.8rem;
}
.eyebrow::before{content:'';width:22px;height:2px;background:var(--green-400);border-radius:2px;flex-shrink:0}
.s-title{
  font-family:'Lora',serif;
  font-size:clamp(1.7rem,3vw,2.4rem);
  font-weight:700;color:var(--text-dark);line-height:1.18;
}
.s-title em{color:var(--green-600);font-style:italic}
.s-sub{font-size:.88rem;color:var(--text-light);line-height:1.85;max-width:460px}

/* reveal */
.rv{opacity:0;transform:translateY(22px);transition:opacity .55s ease,transform .55s ease}
.rv.in{opacity:1;transform:none}
.rv.d1{transition-delay:.07s}.rv.d2{transition-delay:.14s}.rv.d3{transition-delay:.21s}.rv.d4{transition-delay:.28s}


/* ── PROGRAM ── */
.prog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:900px){.prog-grid{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.prog-grid{grid-template-columns:1fr}}
.prog-card{
  background:#fff;border-radius:var(--r-xl);overflow:hidden;
  border:1px solid var(--gray-100);
  transition:transform .28s ease,box-shadow .28s ease;
  text-decoration:none;color:inherit;display:flex;flex-direction:column;
}
.prog-card:hover{transform:translateY(-6px);box-shadow:0 16px 44px rgba(14,35,24,.12);color:inherit}
.prog-top{padding:1.7rem 1.7rem 1.3rem;flex:1}
.prog-ico{
  width:50px;height:50px;border-radius:14px;
  display:flex;align-items:center;justify-content:center;
  font-size:1.5rem;margin-bottom:1.1rem;
}
.prog-card h4{
  font-family:'Lora',serif;font-size:1.2rem;font-weight:700;
  color:var(--text-dark);margin-bottom:.45rem;
}
.prog-card p{font-size:.82rem;color:var(--text-light);line-height:1.75;margin:0}
.prog-foot{
  padding:.9rem 1.7rem 1.4rem;border-top:1px solid var(--gray-100);
  display:flex;align-items:center;justify-content:space-between;
}
.prog-tag{
  font-size:.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;
  padding:3px 10px;border-radius:20px;
}
.prog-arr{
  width:32px;height:32px;border-radius:8px;
  display:flex;align-items:center;justify-content:center;font-size:.85rem;
  transition:transform .2s;
}
.prog-card:hover .prog-arr{transform:translateX(3px)}

/* ── MATERI ── */
.materi-s{background:var(--green-900);overflow:hidden;position:relative}
.materi-s::before{
  content:'';position:absolute;width:500px;height:500px;
  top:-150px;right:-150px;
  background:radial-gradient(circle,rgba(61,171,105,.14) 0%,transparent 70%);
  pointer-events:none;border-radius:50%;
}
.mat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
@media(max-width:900px){.mat-grid{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.mat-grid{grid-template-columns:1fr}}
.mat-card{
  background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
  border-radius:var(--r-xl);overflow:hidden;display:flex;flex-direction:column;
  transition:transform .28s ease,background .28s ease;
}
.mat-card:hover{transform:translateY(-5px);background:rgba(255,255,255,.07)}
.mat-head{padding:1.2rem 1.5rem .7rem;border-bottom:1px solid rgba(255,255,255,.06)}
.mat-kat{
  font-size:.63rem;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;
  padding:3px 10px;border-radius:20px;display:inline-block;
}
.mat-body{padding:1.1rem 1.5rem 1.5rem;flex:1;display:flex;flex-direction:column}
.mat-card h5{
  font-family:'Lora',serif;font-size:1rem;font-weight:700;
  color:#fff;line-height:1.35;flex:1;margin-bottom:.8rem;
}
.mat-card p{font-size:.78rem;color:rgba(255,255,255,.38);line-height:1.7;margin-bottom:1rem}
.mat-dl{
  display:flex;align-items:center;justify-content:center;gap:7px;
  background:var(--green-600);color:#fff;border:none;border-radius:9px;
  padding:.55rem .9rem;font-size:.73rem;font-weight:700;cursor:pointer;
  text-decoration:none;transition:all .2s;letter-spacing:.4px;
}
.mat-dl:hover{background:var(--green-500);color:#fff;transform:translateY(-1px);box-shadow:0 6px 18px rgba(39,107,64,.4)}

/* ── GALERI ── */
.gal-s{background:var(--white)}
.gal-grid{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  grid-template-rows:220px 220px;
  gap:10px;
}
@media(max-width:900px){
  .gal-grid{grid-template-columns:repeat(2,1fr);grid-template-rows:auto}
  .gal-item:first-child{grid-column:1/2;grid-row:1/2}
}
@media(max-width:560px){.gal-grid{grid-template-columns:1fr;grid-template-rows:auto}}
.gal-item{
  border-radius:var(--r-lg);overflow:hidden;position:relative;
  background:var(--green-100);cursor:pointer;
}
.gal-item:first-child{grid-column:1/3;grid-row:1/3}
.gal-ph{
  width:100%;height:100%;display:flex;flex-direction:column;
  align-items:center;justify-content:center;gap:.5rem;
  color:var(--green-400);font-size:.8rem;font-weight:500;
  background:linear-gradient(135deg,var(--green-50),var(--green-100));
  min-height:160px;
}
.gal-ph i{font-size:2rem;color:var(--green-300)}
.gal-ph-img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block}
.gal-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(14,35,24,.75) 0%,transparent 55%);
  opacity:0;transition:opacity .3s;display:flex;align-items:flex-end;padding:.9rem;
}
.gal-item:hover .gal-overlay{opacity:1}
.gal-lbl{font-size:.74rem;font-weight:700;color:#fff}
.gal-item{transition:transform .28s ease}
.gal-item:hover{transform:scale(1.02)}

/* ── PRESTASI ── */
.pres-s{background:var(--gray-50)}
.award-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
@media(max-width:700px){.award-grid{grid-template-columns:1fr}}
.aw-card{
  background:#fff;border-radius:var(--r-lg);padding:1.3rem 1.5rem;
  border:1px solid var(--gray-100);
  display:flex;gap:13px;align-items:flex-start;
  transition:transform .22s,box-shadow .22s;
}
.aw-card:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(14,35,24,.09)}
.aw-ico{
  width:42px;height:42px;border-radius:11px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;font-size:1.2rem;
}
.aw-yr{font-size:.63rem;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;color:var(--green-500);margin-bottom:2px}
.aw-title{font-weight:700;color:var(--text-dark);font-size:.86rem;line-height:1.3;margin-bottom:2px}
.aw-desc{font-size:.76rem;color:var(--text-light);line-height:1.6;margin:0}

/* ── WILAYAH ── */
.wilayah-s{background:var(--green-800)}
.wil-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
@media(max-width:760px){.wil-grid{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.wil-grid{grid-template-columns:1fr}}
.wil-card{
  background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);
  border-radius:var(--r-lg);padding:1.4rem;
  transition:background .2s;text-align:center;
}
.wil-card:hover{background:rgba(255,255,255,.11)}
.wil-ico{font-size:1.7rem;margin-bottom:.6rem;display:block}
.wil-name{font-family:'Lora',serif;font-size:1rem;font-weight:700;color:#fff;margin-bottom:.25rem}
.wil-sub{font-size:.75rem;color:var(--green-200);line-height:1.4}

/* ── CTA ── */
.cta-s{padding:4.5rem 0}
.cta-box{
  background:linear-gradient(135deg,var(--green-800) 0%,var(--green-700) 50%,var(--green-600) 100%);
  border-radius:var(--r-xl);padding:3.5rem 3rem;position:relative;overflow:hidden;
}
.cta-box::before{
  content:'🌱';position:absolute;right:2.5rem;top:50%;
  transform:translateY(-50%);font-size:8rem;opacity:.07;pointer-events:none;
}
.cta-inner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:2rem;position:relative;z-index:1}
.cta-box h2{
  font-family:'Lora',serif;font-size:clamp(1.6rem,3vw,2.3rem);
  font-weight:700;color:#fff;line-height:1.2;
}
.cta-box h2 em{color:var(--green-300);font-style:italic}
.cta-box p{color:rgba(255,255,255,.6);font-size:.87rem;line-height:1.8;margin-top:.6rem;max-width:460px}
.cta-btns{
    display:flex;
    justify-content:center;
    align-items:center;
}


/* ══════════════════════════════════════════════════════
   LANDSCAPE BINAAN — FOTO CARD
══════════════════════════════════════════════════════ */

.landscape-s{
    background:#ffffff;
}

.landscape-heading{
    max-width:720px;
    margin-bottom:2.4rem;
}

.landscape-heading .s-sub{
    max-width:650px;
    margin-top:.8rem;
}

.landscape-grid{
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:16px;
}

/* CARD */
.landscape-card{
    position:relative;

    display:grid;
    grid-template-columns:110px minmax(0, 1fr) 42px;
    align-items:center;

    gap:1.3rem;

    min-height:175px;
    padding:1.25rem;

    background:#ffffff;
    border:1px solid var(--gray-100);
    border-radius:var(--r-xl);

    color:var(--text-dark) !important;
    text-decoration:none !important;

    overflow:hidden;

    transition:
        transform .28s ease,
        box-shadow .28s ease,
        border-color .28s ease;
}

.landscape-card:link,
.landscape-card:visited,
.landscape-card:active{
    color:var(--text-dark) !important;
    text-decoration:none !important;
}

.landscape-card:hover{
    transform:translateY(-5px);

    border-color:var(--green-200);

    box-shadow:
        0 16px 42px rgba(14,35,24,.11);

    color:var(--text-dark) !important;
}

/* FOTO */
.landscape-image{
    width:110px;
    height:120px;

    border-radius:18px;
    overflow:hidden;

    background:var(--green-50);

    flex-shrink:0;
}

.landscape-image img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;
    object-position:center;

    transition:transform .4s ease;
}

.landscape-card:hover .landscape-image img{
    transform:scale(1.08);
}

/* CONTENT */
.landscape-content{
    min-width:0;
    width:100%;
}

.landscape-location{
    display:block;

    margin:0 0 .35rem 0;

    font-size:.63rem;
    font-weight:700;

    letter-spacing:.8px;
    text-transform:uppercase;

    color:var(--green-500) !important;
}

.landscape-content h3{
    margin:0 0 .5rem 0;

    font-family:'Lora',serif;

    font-size:1.08rem;
    font-weight:700;
    line-height:1.3;

    color:var(--text-dark) !important;
}

.landscape-content p{
    margin:0;

    font-size:.78rem;
    line-height:1.65;

    color:var(--text-light) !important;
}

/* ARROW */
.landscape-arrow{
    width:42px;
    height:42px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:12px;

    background:var(--green-50);
    color:var(--green-600);

    font-size:.9rem;

    transition:
        background .25s ease,
        color .25s ease,
        transform .25s ease;
}

.landscape-card:hover .landscape-arrow{
    background:var(--green-700);
    color:#ffffff;

    transform:translate(2px,-2px);
}

/* Hilangkan underline semua isi card */
.landscape-card *,
.landscape-card:hover *,
.landscape-card:visited *{
    text-decoration:none !important;
}


/* ══════════════════════════════════════════════════════
   TABLET
══════════════════════════════════════════════════════ */

@media(max-width:900px){

    .landscape-grid{
        grid-template-columns:1fr;
    }

    .landscape-card{
        grid-template-columns:120px minmax(0, 1fr) 42px;
    }

    .landscape-image{
        width:120px;
        height:115px;
    }
}


/* ══════════════════════════════════════════════════════
   MOBILE
══════════════════════════════════════════════════════ */

@media(max-width:560px){

    .landscape-heading{
        margin-bottom:1.7rem;
    }

    .landscape-grid{
        grid-template-columns:1fr;
        gap:12px;
    }

    .landscape-card{
        grid-template-columns:78px minmax(0, 1fr) 34px;

        gap:.9rem;

        min-height:auto;
        padding:.9rem;

        border-radius:18px;
    }

    .landscape-image{
        width:78px;
        height:88px;

        border-radius:14px;
    }

    .landscape-location{
        margin-bottom:.2rem;

        font-size:.54rem;
        letter-spacing:.45px;
    }

    .landscape-content h3{
        margin-bottom:.3rem;

        font-size:.92rem;
        line-height:1.25;
    }

    .landscape-content p{
        font-size:.68rem;
        line-height:1.45;

        display:-webkit-box;
        -webkit-line-clamp:3;
        -webkit-box-orient:vertical;
        overflow:hidden;
    }

    .landscape-arrow{
        width:34px;
        height:34px;

        border-radius:10px;

        font-size:.75rem;
    }
}


/* ══════════════════════════════════════════════════════
   MOBILE KECIL
══════════════════════════════════════════════════════ */

@media(max-width:400px){

    .landscape-card{
        grid-template-columns:70px minmax(0, 1fr);

        gap:.8rem;

        padding:.8rem;
    }

    .landscape-image{
        width:70px;
        height:82px;

        border-radius:12px;
    }

    .landscape-arrow{
        display:none;
    }

    .landscape-content h3{
        font-size:.88rem;
    }

    .landscape-content p{
        font-size:.66rem;
    }
}
/* ── FLEX UTILS ── */
.flex-between{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem}
.mb-5{margin-bottom:3rem}
.text-center{text-align:center}
.eyebrow-c{justify-content:center}
.mt-2{margin-top:1rem}
.pos-r{position:relative}
@media(max-width:991px){
  .nav-links,.nav-links+*{
    display:none;
  }

  .hamburger{
    display:grid;
  }
}

@media(max-width:600px){
  .art-grid,
  .prog-grid{
    grid-template-columns:1fr;
  }
}

/* ═══════════════════════════════════════
   MOBILE — LANDSCAPE CARD
═══════════════════════════════════════ */
@media(max-width:560px){

    .landscape-grid{
        grid-template-columns:1fr;
        gap:12px;
    }

    .landscape-card{
        grid-template-columns:48px minmax(0, 1fr) 34px;
        align-items:center;
        gap:1rem;

        min-height:auto;
        padding:1.2rem;

        border-radius:18px;
    }

    .landscape-icon{
        width:48px;
        height:48px;

        margin:0;

        border-radius:14px;
        font-size:1.2rem;
    }

    .landscape-content{
        min-width:0;
        width:100%;
    }

    .landscape-location{
        margin:0 0 .25rem 0;

        font-size:.58rem;
        line-height:1.4;
        letter-spacing:.6px;
    }

    .landscape-content h3{
        margin:0 0 .35rem 0;

        font-size:1rem;
        line-height:1.3;
    }

    .landscape-content p{
        margin:0;

        max-width:100%;

        font-size:.74rem;
        line-height:1.55;
    }

    .landscape-arrow{
        width:34px;
        height:34px;

        margin:0;

        border-radius:10px;
        font-size:.78rem;
    }
}

</style>

<style>
/* ══════════════════════════════════════════════════════
   LANDSCAPE / WILAYAH PENDAMPINGAN
══════════════════════════════════════════════════════ */

.landscape-s{
    background:#ffffff;
}

.landscape-grid{
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:18px;
}

/* FOTO LANDSCAPE */
.landscape-image{
    width:110px;
    height:120px;
    border-radius:18px;
    overflow:hidden;
    background:var(--green-50);
    flex-shrink:0;
}

.landscape-image img{
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
    object-position:center;
    transition:transform .4s ease;
}

.landscape-card:hover .landscape-image img{
    transform:scale(1.08);
}

.landscape-card{
    position:relative;

    display:grid;
    grid-template-columns:110px minmax(0, 1fr) 40px;
    align-items:center;
    gap:1.35rem;

    min-height:190px;
    padding:1.8rem 1.9rem;

    background:#ffffff;
    border:1px solid var(--gray-100);
    border-radius:var(--r-xl);

    text-decoration:none !important;
    color:var(--text-dark) !important;

    overflow:hidden;

    transition:
        transform .28s ease,
        box-shadow .28s ease,
        border-color .28s ease;
}

.landscape-card:visited{
    color:var(--text-dark) !important;
}

.landscape-card:hover{
    transform:translateY(-5px);
    box-shadow:0 16px 42px rgba(14,35,24,.11);
    border-color:var(--green-200);
    color:var(--text-dark) !important;
}

.landscape-icon{
    width:64px;
    height:64px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0;

    border-radius:18px;
    background:var(--green-50);
    color:var(--green-600);

    font-size:1.5rem;

    transition:
        background .28s ease,
        color .28s ease,
        transform .28s ease;
}

.landscape-card:hover .landscape-icon{
    background:var(--green-600);
    color:#ffffff;
    transform:scale(1.05);
}

.landscape-content{
    position:relative;
    z-index:2;

    min-width:0;
    width:100%;
}

.landscape-location{
    display:block;
    margin-bottom:.35rem;
    font-size:.66rem;
    font-weight:700;
    letter-spacing:1.1px;
    text-transform:uppercase;
    color:var(--green-500);
}

.landscape-content h3{
    margin:0 0 .45rem;
    font-family:'Lora',serif;
    font-size:1.18rem;
    font-weight:700;
    line-height:1.3;
    color:var(--text-dark);
}

.landscape-content p{
    margin:0;
    max-width:95%;
    font-size:.8rem;
    line-height:1.7;
    color:var(--text-light);
}

.landscape-arrow{
    width:40px;
    height:40px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0;

    border-radius:11px;
    background:var(--green-50);
    color:var(--green-600);

    font-size:.9rem;

    transition:
        background .28s ease,
        color .28s ease,
        transform .28s ease;
}

.landscape-card:hover .landscape-arrow{
    background:var(--green-600);
    color:#ffffff;
    transform:translate(2px,-2px);
}

@media(max-width:850px){
    .landscape-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:560px){
    .landscape-card{
        min-height:auto;
        padding:1.25rem;
    }

    .landscape-icon{
        width:48px;
        height:48px;
        margin-right:.9rem;
        font-size:1.25rem;
    }

    .landscape-content h3{
        font-size:1rem;
    }

    .landscape-content p{
        font-size:.76rem;
    }

    .landscape-arrow{
        width:34px;
        height:34px;
        margin-left:.5rem;
    }

}
@media(max-width:400px){

    .landscape-card{
        grid-template-columns:44px minmax(0, 1fr);
        gap:.85rem;
        padding:1rem;
    }

    .landscape-icon{
        width:44px;
        height:44px;
        border-radius:12px;
        font-size:1.05rem;
    }

    .landscape-arrow{
        display:none;
    }

    .landscape-location{
        font-size:.55rem;
    }

    .landscape-content h3{
        font-size:.94rem;
    }

    .landscape-content p{
        font-size:.71rem;
        line-height:1.5;
    }
}

</style>
</head>
<body>

<!-- ── NAV ── -->
@include('partials.navbar')

<!-- =====================================================
     HERO BERANDA
====================================================== -->
<section class="hero" id="home">

    {{-- SLIDE 1 --}}
    <div class="slide active" id="s0">
        <img
            src="{{ asset('images/hero4.jpg') }}"
            alt="Zwageri Generation"
            style="object-position:center 35%;"
        >
        <div class="slide-overlay"></div>
    </div>

    {{-- SLIDE 2 --}}
    <div class="slide" id="s1">
        <img
            src="{{ asset('images/hero2.jpg') }}"
            alt="Kegiatan Zwageri Generation"
            style="object-position:center 15%;"
        >
        <div class="slide-overlay"></div>
    </div>

    {{-- SLIDE 3 --}}
    <div class="slide" id="s2">
        <img
            src="{{ asset('images/hero9.jpg') }}"
            alt="Prestasi Zwageri Generation"
            style="object-position:center 20%;"
        >
        <div class="slide-overlay"></div>
    </div>


    {{-- CONTENT --}}
    <div class="hero-c">

        <div class="hero-text">

            <div class="hero-sup">
                Generasi Muda dan Konservasi
            </div>

            <h1 class="hero-h1" id="heroTitle">
                Belajar,<br>
                <em>Beraksi,</em><br>
                <span>Menjaga Alam</span>
            </h1>

            <p class="hero-desc" id="heroDesc">
                Zwageri Generation menjadi ruang belajar bagi generasi
                muda untuk mengembangkan pengetahuan, kreativitas,
                kepedulian terhadap lingkungan, konservasi satwa liar,
                dan keberlanjutan alam.
            </p>

            <div class="hero-btns">

           <div class="hero-button-fix">

    <a
        href="{{ route('tentang.index') }}"
        class="hero-link-fix hero-link-green"
    >
        <span>Kenali Zwageri</span>
    </a>

    <a
        href="#asp"
        class="hero-link-fix hero-link-glass"
    >
        <span>Lihat Program</span>
    </a>

</div>

</div>
            </div>

        </div>

    </div>


    {{-- CONTROLS --}}
    <button
        class="slide-prev"
        id="sprev"
        aria-label="Slide sebelumnya"
    >
        <i class="bi bi-chevron-left"></i>
    </button>

    <button
        class="slide-next"
        id="snext"
        aria-label="Slide berikutnya"
    >
        <i class="bi bi-chevron-right"></i>
    </button>


    {{-- DOTS --}}
    <div class="slide-dots" id="dots">

        <button
            class="dot on"
            data-i="0"
            aria-label="Slide 1"
        ></button>

        <button
            class="dot"
            data-i="1"
            aria-label="Slide 2"
        ></button>

        <button
            class="dot"
            data-i="2"
            aria-label="Slide 3"
        ></button>

    </div>


    {{-- SCROLL --}}
    <div class="scroll-hint">
        <span>Gulir</span>
        <div class="scroll-line"></div>
    </div>

</section>



<!-- =====================================================
     TENTANG KAMI
====================================================== -->
<section class="section about-s" id="about">

    <div class="wrap">

        <div class="about-grid">

            {{-- FOTO KIRI --}}
            <div class="about-img-wrap rv">

                <img
                    src="{{ asset('images/hero3.jpeg') }}"
                    alt="Kegiatan Zwageri Generation"
                >

            </div>


            {{-- KONTEN KANAN --}}
            <div class="about-content">

                <div class="eyebrow rv">
                    Tentang Kami
                </div>

                <h2 class="s-title rv d1">
                    Mengenal
                    <em>Zwageri Generation</em>
                </h2>

                <blockquote class="about-q rv d2">
                    “Wadah anak-anak dari desa-desa yang berbatasan
                    dengan kawasan hutan untuk peduli terhadap
                    konservasi dan lingkungan hidup.”
                </blockquote>

                <p class="about-p rv d2">
                    Zwageri Generation merupakan program
                    After School Program (ASP) di bawah naungan
                    <strong>
                        Yayasan Inisiasi Alam Rehabilitasi Indonesia
                        (YIARI)
                    </strong>
                    di Kabupaten Ketapang, Kalimantan Barat.
                </p>

                <p class="about-p rv d3">
                    Pendekatan Zwageri Generation mendorong
                    produktivitas dan peningkatan kapasitas peserta
                    melalui <strong>seni dan budaya lokal</strong>.
                    Seni pertunjukan digunakan sebagai media
                    pembinaan karakter, kreativitas, serta
                    penyadartahuan budaya dan lingkungan.
                </p>

                <div class="about-actions-fix">

                <a
                 href="{{ route('tentang.index') }}"
                 class="about-detail-btn"
                    >
                 <span>Profil Lengkap</span>
                <i class="bi bi-arrow-right"></i>
                </a>

                 <a
                    href="#prestasi"
                    class="about-prestasi-btn"
                    >
                 <span>Lihat Prestasi</span>
                 <i class="bi bi-trophy"></i>
                </a>

                </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="section asp-section" id="asp">

    <div class="wrap">

        <div class="asp-inner rv">

        <div class="asp-layout">

        <div class="asp-text">

    {{-- Label --}}
    <div class="eyebrow" style="margin-bottom:1rem">
        After School Program
    </div>

        {{-- Konten ASP --}}
            <h2 class="s-title" style="margin-bottom:1.2rem">
                After School
                <em>Program</em>
            </h2>

            <p style="font-size:.95rem; color:var(--text-mid); line-height:1.92; margin-bottom:1.4rem;">
                After School Program (ASP) merupakan program
                pendidikan dan penyadartahuan yang bertujuan
                melibatkan anak-anak dan remaja setelah jam
                sekolah dalam proses pembelajaran mengenai
                konservasi lingkungan, satwa liar, khususnya
                orangutan, serta pentingnya menjaga keberlanjutan
                ekosistem.
            </p>

            <p style="font-size:.95rem; color:var(--text-mid); line-height:1.92; margin-bottom:0;">
                Melalui ASP, YIARI memberikan edukasi mengenai
                dampak negatif dari perburuan dan pemeliharaan
                satwa liar, sekaligus menanamkan nilai-nilai
                pelestarian alam sejak usia dini. Kegiatan
                pembelajaran dilaksanakan melalui pendekatan
                yang kreatif, partisipatif, dan dekat dengan
                kehidupan peserta.
            </p>

        </div>

        {{-- Foto ASP --}}
        <div class="asp-image">
        @if($aspFoto)
        <img src="{{ Storage::url($aspFoto->foto) }}"
             alt="Dokumentasi kegiatan After School Program Zwageri Generation">
        @endif
        </div>

    </div>

</div>

        </div>

    </div>

</section>

<style>
.asp-section {
  background: var(--white);
  border-bottom: 1px solid var(--gray-100);
}

.asp-layout {
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 4rem;
  align-items: center;
}
.asp-image {
  border-radius: var(--r-lg);
  overflow: hidden;
  box-shadow: 0 8px 28px rgba(14,35,24,.08);
}

.asp-image img {
  width: 100%;
  height: 100%;
  min-height: 380px;
  object-fit: cover;
  display: block;
}

@media(max-width: 860px) {
  .asp-image img { min-height: 260px; }
}

@media(max-width: 860px) {
  .asp-layout { grid-template-columns: 1fr; gap: 2.5rem; }
}

.asp-points {
  display: flex;
  flex-direction: column;
  gap: 1.4rem;
}

.asp-point {
  display: flex;
  gap: 1rem;
  align-items: flex-start;
  padding: 1.2rem 1.4rem;
  background: var(--gray-50);
  border-radius: var(--r-lg);
  border: 1px solid var(--gray-100);
  transition: transform .22s, box-shadow .22s;
}

.asp-point:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 28px rgba(14,35,24,.08);
}

.asp-point-ico {
  font-size: 1.6rem;
  flex-shrink: 0;
  width: 44px;
  height: 44px;
  background: var(--green-100);
  border-radius: var(--r);
  display: flex;
  align-items: center;
  justify-content: center;
}

.asp-point-title {
  font-family: 'Lora', serif;
  font-size: .95rem;
  font-weight: 700;
  color: var(--text-dark);
  margin-bottom: .3rem;
}

.asp-point-desc {
  font-size: .81rem;
  color: var(--text-light);
  line-height: 1.72;
}

/* =========================================================
   HERO BUTTON FINAL FIX
========================================================= */

.hero-button-fix{
    display:flex !important;
    align-items:center !important;
    gap:14px !important;
    flex-wrap:wrap !important;
    margin-top:2rem !important;
}

a.hero-link-fix{
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:10px !important;

    padding:14px 22px !important;

    border-radius:14px !important;

    font-size:15px !important;
    font-weight:700 !important;
    line-height:1 !important;

    text-decoration:none !important;

    transition:
        transform .25s ease,
        background .25s ease,
        box-shadow .25s ease !important;
}


/* TOMBOL HIJAU */
a.hero-link-green,
a.hero-link-green:link,
a.hero-link-green:visited,
a.hero-link-green:focus,
a.hero-link-green:active{
    background:#2f9b5b !important;
    border:1px solid #2f9b5b !important;

    color:#ffffff !important;

    text-decoration:none !important;

    box-shadow:
        0 10px 28px rgba(0,0,0,.20) !important;
}

a.hero-link-green:hover{
    background:#247c47 !important;
    border-color:#247c47 !important;

    color:#ffffff !important;

    transform:translateY(-3px);
}


/* TOMBOL GLASS PUTIH */
a.hero-link-glass,
a.hero-link-glass:link,
a.hero-link-glass:visited,
a.hero-link-glass:focus,
a.hero-link-glass:active{
    background:rgba(255,255,255,.14) !important;

    border:1px solid rgba(255,255,255,.55) !important;

    color:#ffffff !important;

    text-decoration:none !important;

    backdrop-filter:blur(10px);
    -webkit-backdrop-filter:blur(10px);
}

a.hero-link-glass:hover{
    background:rgba(255,255,255,.25) !important;

    border-color:#ffffff !important;

    color:#ffffff !important;

    transform:translateY(-3px);
}


/* PAKSA ISI TOMBOL PUTIH */
a.hero-link-fix span,
a.hero-link-fix i{
    color:#ffffff !important;
    text-decoration:none !important;
}


/* ICON */
a.hero-link-fix i{
    font-size:16px !important;

    transition:transform .25s ease;
}

a.hero-link-green:hover i{
    transform:translateX(4px);
}

a.hero-link-glass:hover i{
    transform:translateY(3px);
}


/* MOBILE */
@media(max-width:600px){

    .hero-button-fix{
        gap:10px !important;
    }

    a.hero-link-fix{
        padding:13px 18px !important;
        font-size:14px !important;
    }
}

/* =========================================================
   TOMBOL TENTANG ZWAGERI — FINAL FIX
========================================================= */

.about-actions-fix{
    display:flex !important;
    align-items:center !important;
    gap:12px !important;
    flex-wrap:wrap !important;

    margin-top:2rem !important;
}


/* PROFIL LENGKAP */
a.about-detail-btn{
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:10px !important;

    padding:13px 20px !important;

    background:#247447 !important;
    border:1px solid #247447 !important;
    border-radius:13px !important;

    color:#ffffff !important;
    text-decoration:none !important;

    font-size:.9rem !important;
    font-weight:700 !important;

    box-shadow:
        0 8px 22px rgba(36,116,71,.18) !important;

    transition:
        transform .25s ease,
        background .25s ease,
        box-shadow .25s ease !important;
}


/* LIHAT PRESTASI */
a.about-prestasi-btn{
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:10px !important;

    padding:13px 20px !important;

    background:#ffffff !important;

    border:1px solid #b9d9c5 !important;
    border-radius:13px !important;

    color:#247447 !important;
    text-decoration:none !important;

    font-size:.9rem !important;
    font-weight:700 !important;

    transition:
        transform .25s ease,
        background .25s ease,
        border-color .25s ease !important;
}


/* PAKSA TIDAK UNGU */
a.about-detail-btn:link,
a.about-detail-btn:visited,
a.about-detail-btn:focus,
a.about-detail-btn:active{
    color:#ffffff !important;
    text-decoration:none !important;
}

a.about-prestasi-btn:link,
a.about-prestasi-btn:visited,
a.about-prestasi-btn:focus,
a.about-prestasi-btn:active{
    color:#247447 !important;
    text-decoration:none !important;
}


/* HOVER */
a.about-detail-btn:hover{
    background:#1c603a !important;
    color:#ffffff !important;

    transform:translateY(-3px);

    box-shadow:
        0 12px 28px rgba(36,116,71,.25) !important;
}

a.about-prestasi-btn:hover{
    background:#eef8f1 !important;
    border-color:#72b98b !important;

    color:#1c603a !important;

    transform:translateY(-3px);
}


/* ICON */
a.about-detail-btn i,
a.about-prestasi-btn i{
    color:inherit !important;
    font-size:1rem !important;
}


/* MOBILE */
@media(max-width:600px){

    .about-actions-fix{
        gap:10px !important;
    }

    a.about-detail-btn,
    a.about-prestasi-btn{
        padding:12px 17px !important;
        font-size:.85rem !important;
    }
}
/* =========================================================
   TOMBOL APA ITU ASP — FINAL
========================================================= */

.asp-actions{
    display:flex;
    align-items:center;
    margin-top:1.8rem;
}

a.asp-detail-btn{
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:10px !important;

    padding:13px 20px !important;

    background:#247447 !important;
    border:1px solid #247447 !important;
    border-radius:13px !important;

    color:#ffffff !important;
    text-decoration:none !important;

    font-size:.9rem !important;
    font-weight:700 !important;

    box-shadow:
        0 8px 22px rgba(36,116,71,.18) !important;

    transition:
        transform .25s ease,
        background .25s ease,
        box-shadow .25s ease !important;
}

a.asp-detail-btn:link,
a.asp-detail-btn:visited,
a.asp-detail-btn:focus,
a.asp-detail-btn:active{
    color:#ffffff !important;
    text-decoration:none !important;
}

a.asp-detail-btn:hover{
    background:#1c603a !important;
    border-color:#1c603a !important;
    color:#ffffff !important;

    transform:translateY(-3px);

    box-shadow:
        0 12px 28px rgba(36,116,71,.25) !important;
}

a.asp-detail-btn i{
    color:inherit !important;
    font-size:1rem !important;
}
/* =========================================================
   ASP BERANDA — POSISI LEBIH KE TENGAH
========================================================= */

.asp-section .asp-inner{
    width:100%;
}

.asp-section .asp-text{
    width:100%;
    max-width:1050px;

    margin-left:auto;
    margin-right:auto;
}

.asp-section .eyebrow{
    width:100%;
    max-width:1050px;

    margin-left:auto !important;
    margin-right:auto !important;
}

.asp-section .asp-text p{
    width:100%;
    max-width:1050px;
}

.asp-section .asp-actions{
    display:flex;
    align-items:center;

    margin-top:1.8rem;
}
</style>

<!-- ── GALERI ── -->
<section class="section gal-s" id="galeri">
  <div class="wrap">
    <div class="flex-between mb-5 rv">
      <div>
        <div class="eyebrow">Dokumentasi Kegiatan</div>
        <h2 class="s-title">Galeri <em>Zwageri</em></h2>
      </div>
      <a
    href="{{ route('galeri.index') }}"
    class="gallery-all-btn"
>
    <span>Lihat Semua</span>
    <i class="bi bi-arrow-right"></i>
</a>
      <div class="gal-grid">
  <!-- Foto besar (item pertama) -->
  <div class="gal-item rv" style="border-radius:var(--r-xl)">
    <img class="gal-ph-img" src="{{ asset('images/hero12.jpg') }}" alt="Fashion Show">
    <div class="gal-overlay"><span class="gal-lbl">Fashion Show Cheongsam</span></div>
  </div>

  <!-- Foto kecil -->
  <div class="gal-item rv d1">
    <img class="gal-ph-img" src="{{ asset('images/hero2.jpg') }}" alt="Tari Kreasi">
    <div class="gal-overlay"><span class="gal-lbl">Seni Tari</span></div>
  </div>

  <div class="gal-item rv d2">
    <img class="gal-ph-img" src="{{ asset('images/hero3.jpeg') }}" alt="Fashion Show">
    <div class="gal-overlay"><span class="gal-lbl">Pembukaan Acara Pekan Peduli Orangutan 2025</span></div>
  </div>

  <div class="gal-item rv d2">
    <img class="gal-ph-img" src="{{ asset('images/hero13.jpg') }}" alt="Peragaan Busana">
    <div class="gal-overlay"><span class="gal-lbl">Peragaan Busana Adat Nusantara Maitreyawira 2026</span></div>
  </div>

  <div class="gal-item rv d2">
    <img class="gal-ph-img" src="{{ asset('images/hero7.jpg') }}" alt="Gawai Dayak">
    <div class="gal-overlay"><span class="gal-lbl">Festival Lomba Pencak Silat Tanjung Pura Tahun 2025</span></div>
  </div>
</div>
  </div>
</section>

<!-- ── EVENTS ── -->
<section class="section events-s" id="events">
  <div class="wrap">
    <div class="flex-between mb-5 rv">
      <div>
        <div class="eyebrow">Ikuti Kegiatan Kami</div>
        <h2 class="s-title">Event <em>Mendatang</em></h2>
      </div>
      <a href="{{ route('events.index') }}" class="gallery-all-btn">
        <span>Lihat Semua</span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    @if($upcomingEvents->isEmpty())
      <div class="rv" style="text-align:center; padding:3rem 0; color:var(--text-mid);">
        Belum ada event yang dijadwalkan saat ini. Nantikan kegiatan kami selanjutnya!
      </div>
    @else
      <div class="event-grid">
        @foreach($upcomingEvents as $i => $event)
        <a href="{{ route('events.show', $event->slug) }}" class="event-card rv d{{ $i }}">
          <div class="event-img-wrap">
            <img src="{{ $event->gambar_url }}" alt="{{ $event->judul }}" class="event-img">
            <div class="event-date-badge">
              <span class="event-date-day">{{ $event->tanggal_mulai->format('d') }}</span>
              <span class="event-date-month">{{ $event->tanggal_mulai->translatedFormat('M') }}</span>
            </div>
          </div>
          <div class="event-info">
            <div class="event-kategori">{{ $event->kategori }}</div>
            <h3 class="event-title">{{ $event->judul }}</h3>
            <div class="event-meta">
              <i class="bi bi-geo-alt"></i> {{ $event->lokasi }}
            </div>
          </div>
        </a>
        @endforeach
      </div>
    @endif

  </div>
</section>

<!-- ── PRESTASI ── -->
<section class="section pres-s" id="prestasi">
  <div class="wrap">
    <div class="text-center mb-5 rv">
      <div class="eyebrow eyebrow-c">Pencapaian</div>
      <h2 class="s-title">Prestasi <em>Membanggakan</em></h2>
      <p class="s-sub" style="margin:.8rem auto 0;text-align:center">
        {{ $totalPrestasi }} penghargaan diraih Zwageri Generation di berbagai ajang seni budaya
      </p>
    </div>
    <div class="award-grid">
      @foreach($prestasi as $i => $item)
        @php
          $icon = '🌿';
          $bg = '#edf8f2';
          if (str_contains(strtolower($item->peringkat), '1')) { $icon = '🥇'; $bg = '#fff8e6'; }
          elseif (str_contains(strtolower($item->peringkat), '2')) { $icon = '🥈'; $bg = '#f5f5f5'; }
          elseif (str_contains(strtolower($item->peringkat), '3')) { $icon = '🥉'; $bg = '#f8ede5'; }
        @endphp
        <a href="{{ route('prestasi.show', $item) }}"
           class="aw-card rv {{ $i % 2 === 0 ? 'd1' : 'd2' }}"
           style="text-decoration:none;color:inherit;display:flex;">
          <div class="aw-ico" style="background:{{ $bg }}">{{ $icon }}</div>
          <div>
            <div class="aw-yr">{{ $item->tahun }}</div>
            <div class="aw-title">{{ $item->nama_prestasi }}</div>
            <p class="aw-desc">{{ $item->penyelenggara }}</p>
          </div>
        </a>
      @endforeach
    </div>

    @if($totalPrestasi > 8)
    <div class="text-center" style="margin-top:2rem;">
      <a href="{{ route('prestasi.index') }}" class="btn btn-outline-success">Lihat Semua Prestasi</a>
    </div>
    @endif
  </div>
</section>

<!-- ══════════════════════════════════════════════════════
     LANDSCAPE BINAAN
══════════════════════════════════════════════════════ -->
<section class="section landscape-s" id="landscape">
    <div class="wrap">

        <!-- HEADER -->
        <div class="landscape-heading rv">
            <div class="eyebrow">
                Jangkauan Program
            </div>

            <h2 class="s-title">
                Landscape <em>Binaan</em>
            </h2>

            <p class="s-sub">
                Jangkauan pendampingan Zwageri Generation berada pada sejumlah
                landscape yang menjadi ruang pembelajaran, pengembangan kapasitas,
                dan penyadartahuan lingkungan bagi generasi muda.
            </p>
        </div>

        <!-- GRID CARD -->
        <div class="landscape-grid">

            <!-- CARD 1 -->
            <a href="{{ route('landscape.show', 'muara-pawan') }}"
            class="landscape-card rv d1">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/sentap-kancang.jpg') }}"
                        alt="Landscape Sentap Kancang">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Muara Pawan
                    </span>

                    <h3>Sentap Kancang</h3>

                    <p>
                        Wilayah pendampingan generasi muda melalui kegiatan
                        edukasi, kreativitas, dan penyadartahuan lingkungan.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>


            <!-- CARD 2 -->
            <a href="{{ route('landscape.show', 'pulau-cempedak-dan-sekitarnya') }}"
            class="landscape-card rv d2">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/pulau-cempedak.jpg') }}"
                        alt="Landscape Pulau Cempedak">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Kendawangan
                    </span>

                    <h3>Pulau Pesisir Kendawangan</h3>

                    <p>
                        Landscape jangkauan kegiatan edukasi dan
                        penyadartahuan lingkungan bagi anak-anak dan remaja.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>


            <!-- CARD 3 -->
            <a href="{{ route('landscape.show', 'pematang-gadung-sungai-besar') }}"
            class="landscape-card rv d3">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/pematang-gadung.jpg') }}"
                        alt="Landscape Pematang Gadung dan Sungai Besar">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Matan Hilir Selatan
                    </span>

                    <h3>Pematang Gadung & Sungai Besar</h3>

                    <p>
                        Ruang pembelajaran yang mendorong kepedulian generasi muda
                        terhadap lingkungan dan keanekaragaman hayati.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>


            <!-- CARD 4 -->
            <a href="{{ route('landscape.show', 'gunung-tarak') }}"
            class="landscape-card rv d4">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/gunung-tarak.jpg') }}"
                        alt="Landscape HL Gunung Tarak">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Nanga Tayap
                    </span>

                    <h3>HL Gunung Tarak</h3>

                    <p>
                        Landscape yang mendukung pembelajaran mengenai konservasi,
                        kawasan hutan, dan keberlanjutan lingkungan.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>

            <!-- CARD 5 -->
            <a href="{{ route('landscape.show', 'hulu-sungai') }}"
            class="landscape-card rv d1">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/hulu-sungai.jpg') }}"
                        alt="Landscape Hulu Sungai">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Hulu Sungai
                    </span>

                    <h3>Hulu Sungai</h3>

                    <p>
                        Wilayah jangkauan program dalam mendukung edukasi,
                        kreativitas, dan keterlibatan generasi muda.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>


            <!-- CARD 6 -->
            <a href="{{ route('landscape.show', 'bukit-baka-bukit-raya') }}"
            class="landscape-card rv d2">

                <div class="landscape-image">
                    <img
                        src="{{ asset('images/landscape/bukit-baka.jpg') }}"
                        alt="Landscape Bukit Baka Bukit Raya">
                </div>

                <div class="landscape-content">
                    <span class="landscape-location">
                        Kecamatan Serawai
                    </span>

                    <h3>Bukit Baka Bukit Raya</h3>

                    <p>
                        Wilayah jangkauan program dalam mendukung edukasi,
                        kreativitas, dan keterlibatan generasi muda.
                    </p>
                </div>

                <div class="landscape-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>

        </div>
    </div>
</section>

<style>
.f-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 1rem;
}

.f-logo-img {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center top;
  border: 2px solid var(--green-600);
  box-shadow: 0 3px 12px rgba(47,138,82,.35);
  flex-shrink: 0;
}

/* Fallback jika foto tidak load */
.f-logo-img-fallback {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--green-700);
  display: none;
  place-items: center;
  font-size: 1.3rem;
  flex-shrink: 0;
  border: 2px solid var(--green-600);
}


/* ═══════════════════════════════════════════════════
   TAMBAHAN BARU — FONT MODERN (Plus Jakarta Sans)
   + PERBESAR FONT GLOBAL + RESPONSIVE MOBILE/TABLET
═══════════════════════════════════════════════════ */

* {
  font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

body {
  font-size: 16px;
  font-weight: 400;
  letter-spacing: -0.01em;
}

.eyebrow {
  font-size: .8rem !important;
  font-weight: 700 !important;
  letter-spacing: .12em !important;
  text-transform: uppercase;
}

.s-title {
  font-size: clamp(2.2rem, 4.5vw, 3.4rem) !important;
  font-weight: 800 !important;
  line-height: 1.2 !important;
  letter-spacing: -0.02em !important;
}

.s-title em {
  font-style: normal !important;
  font-weight: 800 !important;
}

.s-sub {
  font-size: 1.05rem !important;
  max-width: 600px !important;
}

.hero-h1 {
  font-size: clamp(2.4rem, 5vw, 4.8rem) !important;
  font-weight: 800 !important;
  letter-spacing: -0.03em !important;
  line-height: 1.1 !important;
}

.hero-h1 em {
  font-style: normal !important;
  font-weight: 500 !important;
  opacity: .65;
}

.hero-h1 span {
  font-weight: 800 !important;
}

.hero-desc {
  font-size: 1.15rem !important;
  max-width: 540px !important;
}

.about-p {
  font-size: 1.05rem !important;
  line-height: 2 !important;
}

.about-q {
  font-size: 1.35rem !important;
  font-weight: 600 !important;
  font-style: normal !important;
}

.btn {
  font-size: .95rem !important;
  font-weight: 700 !important;
  letter-spacing: .01em !important;
  padding: .85rem 1.8rem !important;
}

.nav-links > li > a {
  font-size: .95rem !important;
  font-weight: 600 !important;
}

.brand-name {
  font-size: 1.3rem !important;
  font-weight: 700 !important;
}

.brand-sub {
  font-size: .8rem !important;
  font-weight: 600 !important;
  letter-spacing: .15em !important;
}

.prog-card h4 {
  font-size: 1.4rem !important;
  font-weight: 700 !important;
}
.prog-card p {
  font-size: .95rem !important;
}

.mat-card h5 {
  font-size: 1.15rem !important;
  font-weight: 700 !important;
}
.mat-card p {
  font-size: .9rem !important;
}

.aw-title {
  font-size: 1rem !important;
  font-weight: 700 !important;
}
.aw-desc {
  font-size: .9rem !important;
}
.aw-yr {
  font-size: .75rem !important;
}

.wil-name {
  font-size: 1.15rem !important;
  font-weight: 700 !important;
}
.wil-sub {
  font-size: .88rem !important;
}

.gal-lbl {
  font-size: .9rem !important;
}

.f-desc, .f-link, .f-ci {
  font-size: .95rem !important;
}
.f-name {
  font-size: 1.4rem !important;
  font-weight: 700 !important;
}


/* ── NAVBAR MOBILE — DIRAPIKAN ── */
@media (max-width: 991px) {
  .nav-c {
    padding: 0 1.2rem !important;
  }
  .brand {
    gap: 8px !important;
  }
  .brand-logo {
    width: 38px !important;
    height: 38px !important;
  }
  .brand-name {
    font-size: 1rem !important;
    line-height: 1.1 !important;
  }
  .brand-sub {
    font-size: .65rem !important;
  }
  .hamburger {
    width: 44px !important;
    height: 44px !important;
    border-radius: 10px !important;
  }
  .mobile-nav {
    padding: 1.5rem !important;
  }
  .mobile-nav a {
    font-size: 1.05rem !important;
    font-weight: 600 !important;
    padding: .9rem 1rem !important;
    border-bottom: 1px solid var(--gray-100, #eee);
    border-radius: 0 !important;
  }
  .mobile-nav a:last-of-type {
    border-bottom: none;
  }
  .mobile-nav .mn-sec {
    font-size: .68rem !important;
    font-weight: 800 !important;
    letter-spacing: .15em !important;
    margin-top: 1.2rem !important;
  }
  .mobile-nav .btn-green,
  .mobile-nav .nav-cta {
    width: 100% !important;
    justify-content: center !important;
    padding: 1rem !important;
    font-size: 1rem !important;
    border-radius: 12px !important;
  }
}

@media (max-width: 480px) {
  .brand-name {
    font-size: .92rem !important;
  }
  .brand-sub {
    display: none !important;
  }
}


/* ── RESPONSIVE: WILAYAH BINAAN, PRESTASI, GALERI ── */
@media (max-width: 992px) {
  .wil-grid {
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 14px !important;
  }
  .gal-grid {
    grid-template-columns: repeat(2, 1fr) !important;
    grid-template-rows: auto !important;
    gap: 12px !important;
  }
  .gal-item {
    aspect-ratio: 4/3 !important;
    min-height: 200px !important;
  }
  .gal-item:first-child {
    grid-column: 1 / -1 !important;
    grid-row: auto !important;
    aspect-ratio: 16/9 !important;
    min-height: 260px !important;
  }
}

@media (max-width: 860px) {
  .about-grid {
    grid-template-columns: 1fr !important;
    gap: 2.5rem !important;
  }
}

@media (max-width: 900px) {
  .prog-grid {
    grid-template-columns: 1fr !important;
  }
  .mat-grid {
    grid-template-columns: 1fr !important;
  }
}

@media (max-width: 768px) {
  .award-grid {
    grid-template-columns: 1fr !important;
    gap: 14px !important;
  }
  .aw-card {
    padding: 1.4rem !important;
    flex-direction: row !important;
  }
}

@media (max-width: 560px) {
  .wil-grid, .award-grid, .gal-grid,
  .prog-grid, .mat-grid {
    grid-template-columns: 1fr !important;
  }
  .gal-item:first-child {
    grid-column: 1 !important;
  }
  .gal-item, .gal-item:first-child {
    aspect-ratio: 4/3 !important;
    min-height: 220px !important;
  }
  .wil-card {
    padding: 1.5rem !important;
  }
  .section {
    padding: 3rem 0 !important;
  }
  .wrap {
    padding: 0 1.2rem !important;
  }
  .hero-c {
    padding: 0 1.2rem !important;
  }
}

.event-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 1.6rem;
}

.event-card {
  flex: 0 1 340px;
}

@media(max-width: 860px) {
  .event-card { flex: 1 1 100%; max-width: 420px; }
}

.event-card {
  display: block;
  text-decoration: none;
  color: inherit;
  border-radius: var(--r-xl);
  overflow: hidden;
  background: var(--white);
  border: 1px solid var(--gray-100);
  transition: transform .25s, box-shadow .25s;
}

.event-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 14px 34px rgba(14,35,24,.12);
}

.event-img-wrap {
  position: relative;
  aspect-ratio: 4/3;
  overflow: hidden;
}

.event-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .3s;
}

.event-card:hover .event-img {
  transform: scale(1.05);
}

.event-date-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: var(--white);
  border-radius: 10px;
  padding: 6px 10px;
  text-align: center;
  line-height: 1.1;
  box-shadow: 0 4px 12px rgba(0,0,0,.12);
}

.event-date-day {
  display: block;
  font-size: 1.1rem;
  font-weight: 800;
  color: var(--green-700);
}

.event-date-month {
  display: block;
  font-size: .62rem;
  font-weight: 700;
  text-transform: uppercase;
  color: var(--green-400);
  letter-spacing: .5px;
}

.event-info {
  padding: 1.2rem 1.3rem 1.4rem;
}

.event-kategori {
  font-size: .62rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--green-500);
  margin-bottom: .4rem;
}

.event-title {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--green-900);
  line-height: 1.4;
  margin-bottom: .6rem;
}

.event-meta {
  font-size: .82rem;
  color: var(--text-mid);
  display: flex;
  align-items: center;
  gap: 6px;
}
#nav.transparent .hamburger i {
  color: #fff !important;
}

/* Kondisi 2: Navbar solid (setelah scroll, background putih)
   → tombol harus gelap/hijau supaya kontras di atas putih */
#nav.solid .hamburger {
  background: var(--green-50, #edf8f2) !important;
  border: 1.5px solid var(--green-200, #aee4c0) !important;
  color: var(--green-700, #1e4a2e) !important;
}

#nav.solid .hamburger i {
  color: var(--green-700, #1e4a2e) !important;
}

/* Hover state biar interaktif */
.hamburger:hover {
  filter: brightness(1.1);
}

/* Pastikan ukuran icon di dalam tombol terlihat jelas */
.hamburger i {
  font-size: 1.3rem !important;
}
/* =========================================================
   ABOUT BERANDA — FIX
========================================================= */

.about-s{
    background:#f7faf8;
}

.about-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1fr);

    gap:5rem;
    align-items:center;
}

.about-img-wrap{
    position:relative;

    width:100%;
    min-height:560px;

    overflow:hidden;

    border-radius:30px;

    background:#dcefe3;
}

.about-img-wrap img{
    position:absolute;
    inset:0;

    width:100%;
    height:100%;

    display:block;

    object-fit:cover;
    object-position:center;
}

.about-content{
    min-width:0;
}

.about-content .s-title{
    margin:0 0 1.5rem;
}

.about-q{
    margin:0 0 1.7rem;

    padding-left:1.3rem;

    border-left:3px solid #3dab69;

    color:#163d2a;

    font-size:1.18rem !important;
    font-weight:600 !important;
    line-height:1.65;
}

.about-p{
    margin:0 0 1.2rem;

    color:#4d6659;

    font-size:1rem !important;
    line-height:1.9 !important;
}

.about-actions{
    display:flex;
    align-items:center;

    gap:12px;
    flex-wrap:wrap;

    margin-top:1.8rem;
}


/* TABLET */
@media(max-width:900px){

    .about-grid{
        grid-template-columns:1fr;

        gap:3rem;
    }

    .about-img-wrap{
        min-height:480px;
    }
}


/* MOBILE */
@media(max-width:600px){

    .about-grid{
        gap:2.5rem;
    }

    .about-img-wrap{
        min-height:360px;

        border-radius:22px;
    }

    .about-q{
        font-size:1.05rem !important;
    }

    .about-p{
        font-size:.95rem !important;
        line-height:1.85 !important;
    }

    .about-actions{
        align-items:stretch;
    }

    .about-actions .btn{
        justify-content:center;
    }
}
/* =========================================================
   TOMBOL ASP
========================================================= */

.asp-actions{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin-top:1.8rem;
}

.asp-actions a{
    text-decoration:none;
}

@media(max-width:600px){

    .asp-actions{
        align-items:stretch;
    }

    .asp-actions .btn{
        justify-content:center;
    }
}
/* =========================================================
   TOMBOL GALERI — PAKSA HILANGKAN WARNA UNGU
========================================================= */

.gallery-all-btn,
.gallery-all-btn:link,
.gallery-all-btn:visited,
.gallery-all-btn:focus,
.gallery-all-btn:active{
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:9px !important;

    padding:13px 20px !important;

    background:#247447 !important;
    border:1px solid #247447 !important;
    border-radius:13px !important;

    color:#ffffff !important;
    text-decoration:none !important;

    font-size:.9rem !important;
    font-weight:700 !important;

    box-shadow:0 8px 22px rgba(36,116,71,.18) !important;

    transition:
        transform .25s ease,
        background .25s ease,
        box-shadow .25s ease !important;
}

.gallery-all-btn span,
.gallery-all-btn i{
    color:#ffffff !important;
    text-decoration:none !important;
}

.gallery-all-btn:hover{
    background:#1c603a !important;
    border-color:#1c603a !important;
    color:#ffffff !important;

    transform:translateY(-3px);

    box-shadow:0 12px 28px rgba(36,116,71,.25) !important;
}
</style>

@include('partials.footer')

<script>

// ── Slider ──
const slides = document.querySelectorAll('.slide');
const dots   = document.querySelectorAll('.dot');
let cur = 0, timer;

const slideContent = [
  {
    title: 'Belajar,<br><em>Beraksi,</em><br><span>Menjaga Alam</span>',
    desc: 'Zwageri Generation merupakan komunitas edukasi yang membentuk generasi muda peduli lingkungan melalui pembelajaran, kreativitas, konservasi satwa liar, serta pelestarian alam di wilayah sekitar hutan.'
  },
  {
    title: 'Seni Budaya<br><em>Sebagai</em><br><span>Jalan Edukasi</span>',
    desc: 'Melalui tari kreasi dan fashion show budaya Dayak, Zwageri Generation membina karakter, kreativitas, dan kesadaran lingkungan peserta di Kabupaten Ketapang.'
  },
  {
    title: 'Prestasi<br><em>Zwageri</em><br><span>Generation</span>',
    desc: 'Dari Juara 1 Tari Kreasi hingga peserta Pekan Gawai Dayak Kalimantan Barat XI 2026 — Zwageri Generation terus mengharumkan nama Ketapang di kancah regional.'
  }
];

function goTo(n) {
  slides[cur].classList.remove('active');
  dots[cur].classList.remove('on');
  cur = (n + slides.length) % slides.length;
  slides[cur].classList.add('active');
  dots[cur].classList.add('on');
  document.getElementById('heroTitle').innerHTML = slideContent[cur].title;
  document.getElementById('heroDesc').textContent = slideContent[cur].desc;
}

function startTimer() {
  clearInterval(timer);
  timer = setInterval(() => goTo(cur + 1), 5000);
}

document.getElementById('snext').addEventListener('click', () => { goTo(cur + 1); startTimer(); });
document.getElementById('sprev').addEventListener('click', () => { goTo(cur - 1); startTimer(); });
dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.i); startTimer(); }));
startTimer();

// ── Scroll reveal ──
const rvEls = document.querySelectorAll('.rv');
const io = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  });
}, {threshold: .1, rootMargin: '0px 0px -35px 0px'});
rvEls.forEach(el => io.observe(el));
</script>
</body>
</html>
