@extends('layouts.frontend')

@section('title', 'Tentang Zwageri Generation')

@section('content')

@include('partials.navbar')

{{-- HERO --}}
<div style="background:linear-gradient(135deg,#0e2318 0%,#1e4a2e 60%,#276b40 100%);padding:80px 0 60px;position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;opacity:.06;background:url('{{ asset('images/hero1.jpg') }}') center/cover"></div>
  <div class="wrap" style="position:relative;z-index:1;text-align:center;">
    <p style="font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#a8d5b8;margin-bottom:12px;">
      — Mengenal Lebih Dekat
    </p>
    <h1 style="font-family:'Lora',serif;font-size:2.8rem;font-weight:700;color:#fff;margin:0 0 16px;line-height:1.15;">
      Komunitas <em style="color:#3dab69;font-style:italic;">Zwageri Generation</em>
    </h1>
    <p style="color:rgba(255,255,255,.65);font-size:.95rem;max-width:560px;margin:0 auto;line-height:1.85;">
      Generasi muda peduli lingkungan yang tumbuh dari desa-desa di sekitar hutan Ketapang, Kalimantan Barat.
    </p>
  </div>
</div>

<style>
  .tentang-section { padding:60px 0; }
  .eyebrow-t {
    font-size:11px;font-weight:700;letter-spacing:2.5px;
    text-transform:uppercase;color:#2f8a52;
    display:flex;align-items:center;gap:9px;margin-bottom:10px;
  }
  .eyebrow-t::before { content:'';width:22px;height:2px;background:#2f8a52;border-radius:2px; }
  .section-title-t {
    font-family:'Lora',serif;font-size:1.8rem;font-weight:700;
    color:#0e2318;margin:0 0 20px;line-height:1.2;
  }
  .section-title-t em { color:#276b40;font-style:italic; }
  .prose { font-size:.92rem;color:#52796f;line-height:1.9;margin-bottom:14px; }

  /* Visi Misi Cards */
  .vm-grid { display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:10px; }
  @media(max-width:700px){ .vm-grid{ grid-template-columns:1fr } }
  .vm-card {
    border-radius:16px;padding:28px;border:1px solid #e8f5ee;
    background:#fff;
  }
  .vm-card.visi { border-top:4px solid #2f8a52; }
  .vm-card.misi { border-top:4px solid #3dab69; }
  .vm-label {
    font-size:.65rem;font-weight:700;letter-spacing:2px;
    text-transform:uppercase;color:#2f8a52;margin-bottom:10px;display:block;
  }
  .vm-text { font-size:.88rem;color:#52796f;line-height:1.85; }
  .vm-text li { margin-bottom:8px; }

  /* Nilai */
  .nilai-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:10px; }
  @media(max-width:800px){ .nilai-grid{ grid-template-columns:1fr 1fr } }
  @media(max-width:500px){ .nilai-grid{ grid-template-columns:1fr } }
  .nilai-card {
    background:#fff;border-radius:14px;padding:22px;
    border:1px solid #e8f5ee;text-align:center;
    transition:transform .25s,box-shadow .25s;
  }
  .nilai-card:hover { transform:translateY(-4px);box-shadow:0 10px 30px rgba(14,35,24,.09); }
  .nilai-ico { font-size:2rem;margin-bottom:10px;display:block; }
  .nilai-title { font-weight:700;color:#0e2318;font-size:.9rem;margin-bottom:6px; }
  .nilai-desc { font-size:.78rem;color:#6b8c7a;line-height:1.65; }

  /* Wilayah */
  .wilayah-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:10px; }
  @media(max-width:700px){ .wilayah-grid{ grid-template-columns:1fr 1fr } }
  .wilayah-card {
    background:#1e4a2e;border-radius:12px;padding:16px;text-align:center;
    transition:background .2s;
  }
  .wilayah-card:hover { background:#276b40; }
  .wilayah-ico { font-size:1.5rem;display:block;margin-bottom:6px; }
  .wilayah-name { font-weight:700;color:#fff;font-size:.85rem; }
  .wilayah-sub { font-size:.72rem;color:#a8d5b8;margin-top:3px; }

  /* Kontak */
  .kontak-grid { display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:10px; }
  @media(max-width:600px){ .kontak-grid{ grid-template-columns:1fr } }
  .kontak-item {
    display:flex;align-items:flex-start;gap:14px;
    background:#fff;border-radius:12px;padding:16px;border:1px solid #e8f5ee;
  }
  .kontak-ico {
    width:40px;height:40px;border-radius:10px;background:#e8f5ea;
    display:flex;align-items:center;justify-content:center;
    font-size:1.1rem;flex-shrink:0;
  }
  .kontak-label { font-size:.7rem;font-weight:700;color:#2f8a52;text-transform:uppercase;letter-spacing:.5px; }
  .kontak-val { font-size:.85rem;color:#0e2318;font-weight:500;margin-top:2px; }

  /* Divider */
  .section-divider { border:none;border-top:1px solid #e8f5ee;margin:0; }

  /* Prestasi mini */
  .prestasi-grid { display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:10px; }
  @media(max-width:600px){ .prestasi-grid{ grid-template-columns:1fr } }
  .prestasi-item {
    display:flex;gap:12px;align-items:flex-start;
    background:#fff;border-radius:12px;padding:14px;border:1px solid #e8f5ee;
    transition:transform .2s;
  }
  .prestasi-item:hover { transform:translateY(-2px);box-shadow:0 6px 20px rgba(14,35,24,.08); }
  .prestasi-ico { font-size:1.4rem;flex-shrink:0; }
  .prestasi-nama { font-size:.85rem;font-weight:700;color:#0e2318;line-height:1.3; }
  .prestasi-event { font-size:.75rem;color:#6b8c7a;margin-top:3px; }
* {
  font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

body {
  font-size: 16px;
  font-weight: 400;
  letter-spacing: -0.01em;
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

.about-p {
  font-size: 1.05rem !important;
  line-height: 2 !important;
}

.btn {
  font-size: .95rem !important;
  font-weight: 700 !important;
  letter-spacing: .01em !important;
  padding: .85rem 1.8rem !important;
}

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
}

@media (max-width: 480px) {
  .brand-name {
    font-size: .92rem !important;
  }
  .brand-sub {
    display: none !important;
  }
}
* {
  font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

body {
  font-size: 16px;
  font-weight: 400;
  letter-spacing: -0.01em;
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

.about-p {
  font-size: 1.05rem !important;
  line-height: 2 !important;
}

.btn {
  font-size: .95rem !important;
  font-weight: 700 !important;
  letter-spacing: .01em !important;
  padding: .85rem 1.8rem !important;
}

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
}

@media (max-width: 480px) {
  .brand-name {
    font-size: .92rem !important;
  }
  .brand-sub {
    display: none !important;
  }
}

</style>

{{-- SEJARAH --}}
<section class="tentang-section" style="background:#fff;">
  <div class="wrap">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">

      <div>
        <div class="eyebrow-t">Sejarah Komunitas</div>
        <h2 class="section-title-t">Awal Mula <em>Zwageri Generation</em></h2>
        <p class="prose">{{ $profil->sejarah ?? 'Data sejarah belum tersedia.' }}</p>
        <p class="prose">
          Komunitas ini berada di bawah naungan <strong>Yayasan Inisiasi Alam Rehabilitasi Indonesia (YIARI)</strong>
          yang berkomitmen pada rehabilitasi satwa liar dan pemberdayaan masyarakat lokal di Kabupaten Ketapang.
        </p>
        <div style="margin-top:20px;display:flex;gap:24px;flex-wrap:wrap;">
        </div>
      </div>

      <div style="border-radius:20px;overflow:hidden;aspect-ratio:4/3;background:#e8f5ea;">
        <img src="{{ asset('images/hero1.jpg') }}"
             alt="Zwageri Generation"
             style="width:100%;height:100%;object-fit:cover;object-position:center top;">
      </div>

    </div>
  </div>
</section>

<hr class="section-divider">

{{-- VISI MISI --}}
<section class="tentang-section" style="background:#f7faf8;">
  <div class="wrap">
    <div style="text-align:center;margin-bottom:32px;">
      <div class="eyebrow-t" style="justify-content:center;">Arah & Tujuan</div>
      <h2 class="section-title-t">Visi & <em>Misi</em></h2>
    </div>
    <div class="vm-grid">
      <div class="vm-card visi">
        <span class="vm-label">🎯 Visi</span>
        <p class="vm-text">{{ $profil->visi ?? '-' }}</p>
      </div>
      <div class="vm-card misi">
        <span class="vm-label">🚀 Misi</span>
        <ul class="vm-text" style="padding-left:18px;">
          @foreach(explode("\n", $profil->misi ?? '') as $m)
            @if(trim($m))
            <li>{{ trim($m) }}</li>
            @endif
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</section>

<hr class="section-divider">

{{-- NILAI --}}
<section class="tentang-section" style="background:#fff;">
  <div class="wrap">
    <div style="text-align:center;margin-bottom:32px;">
      <div class="eyebrow-t" style="justify-content:center;">Landasan Kami</div>
      <h2 class="section-title-t">Nilai-Nilai <em>Komunitas</em></h2>
    </div>
    <div class="nilai-grid">
      <div class="nilai-card">
        <span class="nilai-ico">🌿</span>
        <div class="nilai-title">Peduli Lingkungan</div>
        <div class="nilai-desc">Menanamkan kesadaran menjaga alam dan satwa liar sejak usia dini.</div>
      </div>
      <div class="nilai-card">
        <span class="nilai-ico">🎭</span>
        <div class="nilai-title">Seni & Budaya</div>
        <div class="nilai-desc">Menggunakan seni pertunjukan sebagai media edukasi dan pembinaan karakter.</div>
      </div>
      <div class="nilai-card">
        <span class="nilai-ico">📚</span>
        <div class="nilai-title">Edukasi Digital</div>
        <div class="nilai-desc">Menyediakan materi pembelajaran digital yang bisa diakses semua peserta.</div>
      </div>
      <div class="nilai-card">
        <span class="nilai-ico">🤝</span>
        <div class="nilai-title">Gotong Royong</div>
        <div class="nilai-desc">Membangun solidaritas antar desa dan komunitas lokal.</div>
      </div>
      <div class="nilai-card">
        <span class="nilai-ico">🏆</span>
        <div class="nilai-title">Berprestasi</div>
        <div class="nilai-desc">Mendorong peserta untuk berprestasi di bidang seni budaya dan lingkungan.</div>
      </div>
      <div class="nilai-card">
        <span class="nilai-ico">🌱</span>
        <div class="nilai-title">Berkelanjutan</div>
        <div class="nilai-desc">Program dirancang untuk berdampak jangka panjang bagi masyarakat lokal.</div>
      </div>
    </div>
  </div>
</section>

<hr class="section-divider">

{{-- WILAYAH BINAAN --}}
<section class="tentang-section" style="background:#0e2318;">
  <div class="wrap">
    <div style="text-align:center;margin-bottom:32px;">
      <div class="eyebrow-t" style="justify-content:center;color:#a8d5b8;">
        <span style="background:#3dab69;width:22px;height:2px;display:inline-block;border-radius:2px;"></span>
        Jangkauan Program
      </div>
      <h2 class="section-title-t" style="color:#fff;">Wilayah <em style="color:#3dab69;">Binaan</em></h2>
      <p style="color:rgba(174,228,192,.55);font-size:.85rem;max-width:460px;margin:0 auto;">
        Peserta berasal dari desa-desa yang berbatasan langsung dengan kawasan konservasi
      </p>
    </div>
    <div class="wilayah-grid">
      <div class="wilayah-card">
        <span class="wilayah-ico">🏘️</span>
        <div class="wilayah-name">Muara Pawan</div>
        <div class="wilayah-sub">Kecamatan Muara Pawan</div>
      </div>
      <div class="wilayah-card">
        <span class="wilayah-ico">🏝️</span>
        <div class="wilayah-name">Pulau Cempedak & Bawal</div>
        <div class="wilayah-sub">Kecamatan Kendawangan</div>
      </div>
      <div class="wilayah-card">
        <span class="wilayah-ico">🌾</span>
        <div class="wilayah-name">Pematang Gadung</div>
        <div class="wilayah-sub">Kecamatan Matan Hilir Selatan</div>
      </div>
      <div class="wilayah-card">
        <span class="wilayah-ico">⛰️</span>
        <div class="wilayah-name">HL Gunung Tarak</div>
        <div class="wilayah-sub">Kecamatan Nanga Tayap</div>
      </div>
      <div class="wilayah-card">
        <span class="wilayah-ico">🪨</span>
        <div class="wilayah-name">Batu Lapis</div>
        <div class="wilayah-sub">Kecamatan Hulu Sungai</div>
      </div>
      <div class="wilayah-card" style="background:rgba(61,171,105,.15);border:1px solid rgba(61,171,105,.3);">
        <span class="wilayah-ico">📍</span>
        <div class="wilayah-name" style="color:#a8d5b8;">Terus Berkembang</div>
        <div class="wilayah-sub">Wilayah baru terus ditambahkan</div>
      </div>
    </div>
  </div>
</section>

<hr class="section-divider">

{{-- PRESTASI --}}
@if($prestasi->count())
<section class="tentang-section" style="background:#f7faf8;">
  <div class="wrap">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
      <div>
        <div class="eyebrow-t">Pencapaian</div>
        <h2 class="section-title-t" style="margin-bottom:0;">Prestasi <em>Membanggakan</em></h2>
      </div>
      <a href="/#prestasi" style="font-size:.82rem;font-weight:600;color:#2f8a52;text-decoration:none;">
        Lihat semua →
      </a>
    </div>
    <div class="prestasi-grid">
      @foreach($prestasi as $p)
      <div class="prestasi-item">
        <span class="prestasi-ico">
          {{ str_contains($p->peringkat,'1') ? '🥇' : (str_contains($p->peringkat,'2') ? '🥈' : (str_contains($p->peringkat,'3') ? '🥉' : '🌟')) }}
        </span>
        <div>
          <div class="prestasi-nama">{{ $p->nama_prestasi }}</div>
          <div class="prestasi-event">{{ $p->penyelenggara }} · {{ $p->tahun }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<hr class="section-divider">
@endif




@endsection

