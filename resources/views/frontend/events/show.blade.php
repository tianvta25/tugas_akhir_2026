@extends('layouts.frontend')

@section('title', $event->judul . ' - Zwageri Generation')

@section('content')

{{-- Hero Gambar --}}
<section class="position-relative" style="min-height: 380px; overflow: hidden;">
    @if($event->gambar)
        <img src="{{ asset('storage/' . $event->gambar) }}"
             alt="{{ $event->judul }}"
             class="w-100"
             id="heroEventImg"
             style="height: 380px; object-fit: cover; filter: brightness(0.55); cursor: zoom-in;"
             onclick="openLightbox('{{ asset('storage/' . $event->gambar) }}', '{{ $event->judul }}')">
    @else
        <div style="height: 380px; background: linear-gradient(135deg, #1B4332 0%, #2D6A4F 100%);"></div>
    @endif

    {{-- Overlay Text --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end"
         style="background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.1) 60%, transparent 100%); pointer-events: none;">
        <div class="container pb-4" style="pointer-events: auto;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.index') }}" class="text-white-50 text-decoration-none">Kegiatan</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">Detail</li>
                </ol>
            </nav>

            @php
                $catBadge = [
                    'Konservasi'  => 'bg-success',
                    'Edukasi'     => 'bg-primary',
                    'Kreativitas' => 'bg-warning text-dark',
                    'Lainnya'     => 'bg-secondary',
                ];
            @endphp
            <span class="badge {{ $catBadge[$event->kategori] ?? 'bg-secondary' }} mb-2">
                {{ $event->kategori }}
            </span>

            <h1 class="text-white fw-bold mb-1" style="text-shadow: 0 2px 8px rgba(0,0,0,.5);">
                {{ $event->judul }}
            </h1>

            @if($event->gambar)
            <div class="text-white-50 small mt-1">
                <i class="ti ti-zoom-in me-1"></i> Klik foto untuk memperbesar
            </div>
            @endif
        </div>
    </div>
</section>

{{-- LIGHTBOX MODAL --}}
<div id="lightboxModal"
     onclick="closeLightbox()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92);
            z-index:9999; align-items:center; justify-content:center; cursor:zoom-out;">
    <div onclick="event.stopPropagation()"
         style="position:relative; max-width:90vw; max-height:90vh;">
        <button onclick="closeLightbox()"
                style="position:absolute; top:-40px; right:0; background:none; border:none;
                       color:#fff; font-size:28px; cursor:pointer; line-height:1;">
            <i class="ti ti-x"></i>
        </button>
        <img id="lightboxImg" src="" alt=""
             style="max-width:90vw; max-height:85vh; object-fit:contain;
                    border-radius:10px; box-shadow:0 8px 40px rgba(0,0,0,.6);">
        <div id="lightboxCaption"
             style="text-align:center; color:#ccc; font-size:13px; margin-top:10px;"></div>
    </div>
</div>

{{-- Konten Utama --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            {{-- Kolom Kiri --}}
            <div class="col-lg-8">

                {{-- Tentang Kegiatan --}}
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                    <h4 class="fw-bold mb-3" style="color: #1B4332;">Tentang Kegiatan</h4>
                    <div class="text-muted lh-lg" style="white-space: pre-line; font-size: 1rem;">{{ $event->deskripsi }}</div>
                </div>

                {{-- Form Pendaftaran --}}
                @if($event->buka_pendaftaran)
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;" id="form-daftar">
                    <h4 class="fw-bold mb-1" style="color: #1B4332;">
                        <i class="ti ti-clipboard-list me-2"></i>Daftar Kegiatan
                    </h4>

                    {{-- Info kuota --}}
                    @if($event->kuota)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Kuota tersisa</span>
                            <span class="fw-bold small" style="color:#1B4332;">
                                {{ $event->kuota - $event->jumlah_pendaftar }} / {{ $event->kuota }} tempat
                            </span>
                        </div>
                        <div class="progress" style="height:6px; border-radius:10px;">
                            @php
                                $persen = min(100, round(($event->jumlah_pendaftar / $event->kuota) * 100));
                                $barColor = $persen >= 100 ? '#dc2626' : ($persen >= 75 ? '#f59e0b' : '#1B4332');
                            @endphp
                            <div class="progress-bar" style="width:{{ $persen }}%; background:{{ $barColor }};"></div>
                        </div>
                    </div>
                    @endif

                    {{-- Batas waktu daftar --}}
                    @if($event->batas_daftar)
                    <div class="alert d-flex gap-2 align-items-center mb-3"
                         style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:10px 14px; font-size:13px;">
                        <i class="ti ti-clock" style="color:#1B4332;"></i>
                        <span>Pendaftaran ditutup pada <strong>{{ $event->batas_daftar->translatedFormat('d F Y, H:i') }} WIB</strong></span>
                    </div>
                    @endif

                    @if($event->is_kuota_penuh)
                        {{-- Kuota penuh --}}
                        <div class="text-center py-4" style="background:#fef2f2; border-radius:10px;">
                            <i class="ti ti-user-off" style="font-size:2rem; color:#dc2626; display:block; margin-bottom:8px;"></i>
                            <div class="fw-bold" style="color:#dc2626;">Kuota Penuh</div>
                            <div class="text-muted small mt-1">Maaf, kuota pendaftaran untuk kegiatan ini sudah penuh.</div>
                        </div>
                    @else
                        {{-- Alert error --}}
                        @if(session('error'))
                            <div class="alert alert-danger d-flex gap-2 mb-3" style="border-radius:10px;">
                                <i class="ti ti-alert-circle"></i> {{ session('error') }}
                            </div>
                        @endif

                        {{-- Alert sukses (fallback) --}}
                        @if(session('success'))
                            <div class="alert alert-success d-flex gap-2 mb-3" style="border-radius:10px;">
                                <i class="ti ti-circle-check"></i> {{ session('success') }}
                            </div>
                        @endif

                        {{-- Form --}}
                        <form action="{{ route('events.daftar', $event->slug) }}" method="POST" class="mt-3">
                         @csrf

                        <div class="daftar-field-group">

                        <div class="daftar-field">
                        <label class="daftar-label">Nama Lengkap<span class="daftar-required">*</span></label>
                        <input type="text" name="nama"
                        class="daftar-input @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap">
                        @error('nama')<div class="daftar-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="daftar-field">
                        <label class="daftar-label">Usia<span class="daftar-required">*</span></label>
                        <input type="number" name="usia" min="1" max="120"
                         class="daftar-input @error('usia') is-invalid @enderror"
                        value="{{ old('usia') }}"
                        placeholder="Contoh: 20">
                         @error('usia')<div class="daftar-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="daftar-field">
                         <label class="daftar-label">Email<span class="daftar-required">*</span></label>
                         <input type="email" name="email"
                            class="daftar-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                             placeholder="contoh@email.com">
                         @error('email')<div class="daftar-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="daftar-field">
                        <label class="daftar-label">No. HP/WhatsApp<span class="daftar-required">*</span></label>
                        <input type="text" name="no_hp"
                         class="daftar-input @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp') }}"
                         placeholder="08xxxxxxxxxx">
                        @error('no_hp')<div class="daftar-error">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="daftar-submit">
                        <i class="ti ti-send"></i> Daftar Sekarang
                         </button>

                        </div>
                        </form>
                    @endif
                </div>
                @endif

                {{-- Link Feedback (tampil jika event sudah selesai dan ada link) --}}
                @if($event->is_expired && $event->link_feedback)
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border-left: 4px solid #1B4332 !important;">
                    <h5 class="fw-bold mb-2" style="color: #1B4332;">
                        <i class="ti ti-star me-2"></i>Berikan Feedback Kamu
                    </h5>
                    <p class="text-muted small mb-3">
                        Kegiatan ini sudah selesai. Bantu kami berkembang dengan mengisi form feedback berikut!
                    </p>
                    <a href="{{ $event->link_feedback }}" target="_blank"
                       class="btn btn-outline-success">
                        <i class="ti ti-external-link me-1"></i> Isi Google Form Feedback
                    </a>
                </div>
                @endif

                {{-- Galeri Kegiatan --}}
@if($galeriKegiatan->isNotEmpty())
<div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
    <h5 class="fw-bold mb-3" style="color: #1B4332;">
        <i class="ti ti-photo me-2"></i>Galeri Kegiatan
    </h5>
    <div class="row g-3">
        @foreach($galeriKegiatan as $galeri)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px; overflow: hidden;">

                @if($galeri->foto)
                <div class="position-relative gal-hover-wrap" style="cursor: zoom-in;"
                onclick="openLightbox('{{ Storage::url($galeri->foto) }}', '{{ $galeri->nama_album }}')">
                    <img src="{{ Storage::url($galeri->foto) }}"
                         alt="{{ $galeri->nama_album }}"
                         style="height: 140px; object-fit: cover; width: 100%; display: block;">

                    {{-- Tombol ke halaman galeri --}}
                    <a href="{{ route('galeri.show', $galeri) }}"
                    onclick="event.stopPropagation()"
                    class="galeri-link-badge"
                         style="position:absolute; top:10px; right:10px;
                            background:rgba(27,67,50,.92); backdrop-filter:blur(4px);
                            border-radius:20px; padding:6px 12px;
                            display:flex; align-items:center; gap:5px;
                            color:#fff; text-decoration:none; font-size:11.5px; font-weight:700;
                            box-shadow:0 4px 12px rgba(0,0,0,.25);
                            opacity:0; transform:translateY(-4px);
                            transition:opacity .2s, transform .2s;">
                        <i class="ti ti-external-link" style="font-size:13px;"></i>
                            Lihat Galeri
                        </a>
                </div>
                @else
                <div style="height:140px; background: linear-gradient(135deg, #d8f3dc, #b7e4c7);"></div>
                @endif

                <a href="{{ route('galeri.show', $galeri) }}" class="text-decoration-none">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-0" style="color: #1B4332; font-size: 0.85rem;">
                            {{ $galeri->nama_album }}
                        </h6>
                    </div>
                </a>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

                {{-- Event Terkait --}}
                @if($relatedEvents->isNotEmpty())
                <div class="mt-2">
                    <h5 class="fw-bold mb-3" style="color: #1B4332;">Kegiatan Terkait</h5>
                    <div class="row g-3">
                        @foreach($relatedEvents as $related)
                        <div class="col-md-4">
                            <a href="{{ route('events.show', $related->slug) }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 event-card-small"
                                     style="border-radius: 10px; overflow: hidden; transition: transform .2s;">
                                    @if($related->gambar)
                                        <img src="{{ asset('storage/' . $related->gambar) }}"
                                             alt="{{ $related->judul }}"
                                             style="height: 110px; object-fit: cover; width: 100%;">
                                    @else
                                        <div style="height:110px; background: linear-gradient(135deg, #d8f3dc, #b7e4c7);"></div>
                                    @endif
                                    <div class="card-body p-3">
                                        <div class="text-muted small mb-1">{{ $related->tanggal_mulai->format('d M Y') }}</div>
                                        <h6 class="fw-bold mb-0" style="color: #1B4332; font-size: 0.85rem; line-height: 1.3;">
                                            {{ $related->judul }}
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar Info --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; position: sticky; top: 90px;">
                    <div class="card-header border-0 pb-0 pt-4 px-4">
                        <h5 class="fw-bold" style="color: #1B4332;">Informasi Kegiatan</h5>
                    </div>
                    <div class="card-body px-4 pb-4">

                        {{-- Status --}}
                        <div class="mb-4">
                            @if($event->is_expired)
                                <span class="badge bg-dark px-3 py-2 fs-6">Kegiatan Selesai</span>
                            @elseif($event->is_kuota_penuh)
                                <span class="badge bg-danger px-3 py-2 fs-6">Kuota Penuh</span>
                            @elseif($event->is_pendaftaran_buka)
                                <span class="badge bg-success px-3 py-2 fs-6">
                                    <span class="blink">●</span> Pendaftaran Dibuka
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 fs-6">
                                    <span class="blink">●</span> Akan Datang
                                </span>
                            @endif
                        </div>

                        {{-- Tanggal --}}
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3 mt-1" style="width:36px; height:36px; background:#d8f3dc; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2D6A4F" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div>
                                <div class="text-muted small">Tanggal</div>
                                <div class="fw-semibold">{{ $event->tanggal_mulai->translatedFormat('d F Y') }}</div>
                                @if($event->tanggal_selesai && $event->tanggal_selesai != $event->tanggal_mulai)
                                    <div class="text-muted small">s/d {{ $event->tanggal_selesai->translatedFormat('d F Y') }}</div>
                                @endif
                            </div>
                        </div>

                        {{-- Waktu --}}
                        @if($event->waktu_mulai)
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3 mt-1" style="width:36px; height:36px; background:#d8f3dc; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2D6A4F" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div class="text-muted small">Waktu</div>
                                <div class="fw-semibold">
                                    {{ $event->waktu_mulai }}
                                    @if($event->waktu_selesai) — {{ $event->waktu_selesai }} WIB @else WIB @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Lokasi --}}
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3 mt-1" style="width:36px; height:36px; background:#d8f3dc; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2D6A4F" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <div class="text-muted small">Lokasi</div>
                                <div class="fw-semibold">{{ $event->lokasi }}</div>
                            </div>
                        </div>

                        {{-- Kategori --}}
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3 mt-1" style="width:36px; height:36px; background:#d8f3dc; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2D6A4F" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            </div>
                            <div>
                                <div class="text-muted small">Kategori</div>
                                <div class="fw-semibold">{{ $event->kategori }}</div>
                            </div>
                        </div>

                        {{-- Kuota (jika pendaftaran dibuka) --}}
                        @if($event->buka_pendaftaran && $event->kuota)
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3 mt-1" style="width:36px; height:36px; background:#d8f3dc; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2D6A4F" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <div class="text-muted small">Kuota Peserta</div>
                                <div class="fw-semibold">{{ $event->jumlah_pendaftar }}/{{ $event->kuota }} terdaftar</div>
                            </div>
                        </div>
                        @endif

                        <hr>

                        {{-- Tombol daftar atau kembali --}}
                        @if($event->is_pendaftaran_buka && !$event->is_kuota_penuh)
                            <a href="#form-daftar" class="btn btn-success w-100 mb-2">
                                <i class="ti ti-clipboard-list me-1"></i> Daftar Sekarang
                            </a>
                        @endif

                        <a href="{{ route('events.index') }}" class="btn btn-outline-success w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            Lihat Semua Kegiatan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.gal-hover-wrap:hover .galeri-link-badge {
    opacity: 1;
    transform: translateY(0);
}
@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}
.blink { animation: blink 1.5s infinite; }
#lightboxModal { display: none; }
#lightboxModal.active { display: flex !important; }
@keyframes fadeInScale {
    from { opacity: 0; transform: scale(0.85); }
    to   { opacity: 1; transform: scale(1); }
}
#lightboxModal.active img { animation: fadeInScale 0.25s ease; }
* { font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important; }
body { font-size: 16px; font-weight: 400; letter-spacing: -0.01em; }
.btn { font-size: .95rem !important; font-weight: 700 !important; letter-spacing: .01em !important; padding: .85rem 1.8rem !important; }
@media (max-width: 991px) {
    .nav-c { padding: 0 1.2rem !important; }
    .brand { gap: 8px !important; }
    .brand-logo { width: 38px !important; height: 38px !important; }
    .brand-name { font-size: 1rem !important; line-height: 1.1 !important; }
    .hamburger { width: 44px !important; height: 44px !important; border-radius: 10px !important; }
}
@media (max-width: 480px) {
    .brand-name { font-size: .92rem !important; }
    .brand-sub { display: none !important; }
}

/* ===== FORM PENDAFTARAN (disamakan dengan form evaluasi) ===== */
.daftar-field-group {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.daftar-field {
    padding: 18px 20px;
    background: #ffffff;
    border: 1px solid #dbece2;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(16, 71, 45, 0.05);
}

.daftar-label {
    display: block;
    margin: 0 0 10px;
    color: #092f21;
    font-size: 14px;
    font-weight: 700;
}

.daftar-required {
    color: #d64545;
    margin-left: 2px;
}

.daftar-input {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #d5e9dc;
    border-radius: 12px;
    background: #f8fcf9;
    color: #092f21;
    font-family: 'DM Sans', 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s ease, background 0.2s ease;
}

.daftar-input:focus {
    border-color: #23864d;
    background: #ffffff;
}

.daftar-input.is-invalid {
    border-color: #d64545;
    background: #fdecec;
}

.daftar-error {
    margin-top: 6px;
    color: #a02020;
    font-size: 12px;
}

.daftar-submit {
    appearance: none;
    border: none;
    cursor: pointer;
    width: 100%;
    padding: 15px 20px;
    border-radius: 14px;
    background: #23864d;
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform 0.2s ease, background 0.2s ease;
}

.daftar-submit:hover {
    background: #176b3b;
    transform: translateY(-2px);
    color: #ffffff;
}
</style>

<script>
function openLightbox(src, caption) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxCaption').textContent = caption;
    const modal = document.getElementById('lightboxModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    const modal = document.getElementById('lightboxModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection
