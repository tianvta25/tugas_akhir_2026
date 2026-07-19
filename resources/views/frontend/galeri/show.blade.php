@extends('layouts.frontend')

@section('title', $galeri->nama_album . ' — Galeri Zwageri')

@section('content')


<style>
.show-wrap { max-width:900px; margin:0 auto; padding:90px 20px 80px; }
.show-back {
    display:inline-flex; align-items:center; gap:6px;
    color:#2f8a52; font-size:.82rem; font-weight:600;
    text-decoration:none; margin-bottom:20px;
    padding:6px 14px; border-radius:8px; border:1.5px solid #e8f5ee;
    transition:background .2s;
  }
  .show-back:hover { background:#edf8f2; }

  .show-hero { width:100%; max-height:480px; object-fit:cover; border-radius:16px; display:block; }

  .show-info { margin:24px 0; }
  .show-badges { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
  .show-kat {
    font-size:.7rem; font-weight:700; letter-spacing:1px; text-transform:uppercase;
    padding:4px 12px; border-radius:20px;
  }
  .show-title { font-family:'Lora',serif; font-size:1.7rem; font-weight:700; color:#0e2318; margin:0 0 6px; }
  .show-date  { font-size:.82rem; color:#6b8c7a; margin-bottom:16px; }
  .show-desc  { font-size:.9rem; color:#52796f; line-height:1.8; }

  .show-divider { border:none; border-top:1px solid #e8f5ee; margin:24px 0; }

  .foto-tambahan-grid {
    display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:10px;
  }
  .foto-tambahan-grid a { display:block; border-radius:12px; overflow:hidden; }
  .foto-tambahan-grid img {
    width:100%; height:160px; object-fit:cover;
    transition:transform .3s; display:block;
  }
  .foto-tambahan-grid a:hover img { transform:scale(1.05); }

  .section-sub {
    font-size:.7rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase;
    color:#2f8a52; margin-bottom:12px; display:block;
  }

  /* Lightbox */
  .lightbox { display:none; position:fixed; inset:0; background:rgba(0,0,0,.9); z-index:9999; align-items:center; justify-content:center; }
  .lightbox.open { display:flex; }
  .lightbox img { max-width:90vw; max-height:90vh; border-radius:8px; object-fit:contain; }
  .lightbox-close { position:absolute; top:20px; right:24px; color:#fff; font-size:2rem; cursor:pointer; background:none; border:none; }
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

<div class="show-wrap">

  <a href="{{ route('galeri.index') }}" class="show-back">← Kembali ke Galeri</a>

  {{-- Foto Utama --}}
  <img src="{{ Storage::url($galeri->foto) }}"
       alt="{{ $galeri->nama_album }}"
       class="show-hero">

  {{-- Info --}}
  <div class="show-info">
    <div class="show-badges">
      @php
        $katStyle = match(strtolower($galeri->kategori)) {
          'kegiatan'   => 'background:#d6f1e2;color:#1e4a2e',
          'prestasi'   => 'background:#faeeda;color:#854f0b',
          'konservasi' => 'background:#dce9f8;color:#185fa5',
          default      => 'background:#f0f0f0;color:#555',
        };
      @endphp
      <span class="show-kat" style="{{ $katStyle }}">{{ $galeri->kategori }}</span>
      @if($galeri->is_cover)
        <span class="show-kat" style="background:#1e4a2e;color:#fff;">★ Cover Utama</span>
      @endif
    </div>

    <h1 class="show-title">{{ $galeri->nama_album }}</h1>
    <p class="show-date">📅 {{ $galeri->tanggal_kegiatan->translatedFormat('d F Y') }}</p>

    @if($galeri->deskripsi)
    <p class="show-desc">{{ $galeri->deskripsi }}</p>
    @endif
  </div>

  {{-- Foto Tambahan --}}
  @if($galeri->fotos->count())
  <hr class="show-divider">
  <span class="section-sub">📷 Foto Lainnya ({{ $galeri->fotos->count() }})</span>
  <div class="foto-tambahan-grid">
    @foreach($galeri->fotos->sortBy('urutan') as $foto)
    <a href="{{ Storage::url($foto->foto) }}"
       onclick="openLightbox(this.href); return false;">
      <img src="{{ Storage::url($foto->foto) }}" alt="Foto {{ $loop->iteration }}">
    </a>
    @endforeach
  </div>
  @endif

  {{-- Navigasi bawah --}}
  <hr class="show-divider">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <a href="{{ route('galeri.index') }}" class="show-back">← Lihat Semua Galeri</a>
    <span style="font-size:.75rem;color:#aaa;">
      Dipublikasikan {{ $galeri->created_at->translatedFormat('d M Y') }}
    </span>
  </div>

</div>

{{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
  <button class="lightbox-close" onclick="closeLightbox()">✕</button>
  <img id="lightboxImg" src="" alt="">
</div>

{{-- FOOTER --}}


<script>
function openLightbox(src) {
  document.getElementById('lightboxImg').src = src;
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection
