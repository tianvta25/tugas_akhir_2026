{{--
    NAVBAR ZWAGERI GENERATION
    Cara pakai: @include('components.navbar') atau taruh langsung di layout utama
    Letakkan file ini di: resources/views/components/navbar.blade.php
--}}

<style>
    /* ══════════════════════════════════════
       NAVBAR
    ══════════════════════════════════════ */
    .zw-nav {
        background: #ffffff;
        border-bottom: 1px solid #E5EFE8;
        height: 68px;
        padding: 0 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        position: sticky;
        top: 0;
        z-index: 999;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* ── BRAND ── */
    .zw-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        flex-shrink: 0;
    }
    .zw-brand-logo {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #EAF5ED;
        border: 1.5px solid #C5E5CF;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .zw-brand-logo img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }
    .zw-brand-name {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #1B4332;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .zw-brand-sub {
        display: block;
        font-size: 10px;
        color: #52A06C;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        line-height: 1.2;
    }

    /* ── MENU ── */
    .zw-menu {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 2px;
        flex: 1;
        justify-content: center;
    }
    .zw-menu-item {
        position: relative;
    }
    .zw-menu-link {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 14px;
        font-weight: 500;
        color: #444444;
        padding: 7px 13px;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.15s, color 0.15s;
        border: none;
        background: none;
        font-family: inherit;
    }
    .zw-menu-link:hover {
        background: #EFF8F2;
        color: #1B4332;
    }
    .zw-menu-link.active {
        color: #1B4332;
        font-weight: 600;
    }
    .zw-menu-link.active::after {
        content: '';
        position: absolute;
        bottom: -19px;
        left: 50%;
        transform: translateX(-50%);
        width: 22px;
        height: 2.5px;
        background: #2D6A4F;
        border-radius: 2px;
    }
    .zw-menu-chevron {
        font-size: 12px;
        color: #AAAAAA;
        transition: transform 0.2s;
    }
    .zw-menu-item:hover .zw-menu-chevron {
        transform: rotate(180deg);
    }

    /* ── DROPDOWN ── */
    .zw-dropdown {
        position: absolute;
        top: calc(100% + 14px);
        left: 0;
        background: #ffffff;
        border: 1px solid #E5EFE8;
        border-radius: 12px;
        box-shadow: 0 8px 28px rgba(27, 67, 50, 0.1);
        padding: 6px;
        min-width: 170px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-4px);
        transition: opacity 0.18s, transform 0.18s, visibility 0.18s;
        z-index: 1000;
    }
    .zw-menu-item:hover .zw-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .zw-dropdown a {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 12px;
        font-size: 13.5px;
        color: #333333;
        text-decoration: none;
        border-radius: 8px;
        transition: background 0.12s, color 0.12s;
        font-weight: 400;
    }
    .zw-dropdown a:hover {
        background: #EFF8F2;
        color: #1B4332;
    }
    .zw-dropdown a i {
        font-size: 15px;
        color: #6DAE87;
        flex-shrink: 0;
    }

    /* ── LOGIN BUTTON ── */
    .zw-login-btn {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #1B4332;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 600;
        padding: 0 18px;
        height: 40px;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        font-family: inherit;
        transition: background 0.15s, transform 0.1s;
    }
    .zw-login-btn:hover {
        background: #2D6A4F;
        color: #ffffff;
    }
    .zw-login-btn:active {
        transform: scale(0.97);
    }
    .zw-login-btn i {
        font-size: 16px;
    }

    /* ── HAMBURGER (mobile) ── */
    .zw-hamburger {
        display: none;
        background: none;
        border: 1px solid #E5EFE8;
        border-radius: 8px;
        padding: 7px 9px;
        cursor: pointer;
        color: #1B4332;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* ── MOBILE DRAWER ── */
    .zw-mobile-menu {
        display: none;
        flex-direction: column;
        background: #fff;
        border-top: 1px solid #E5EFE8;
        padding: 1rem 1.5rem;
        gap: 4px;
        font-family: 'Inter', -apple-system, sans-serif;
    }
    .zw-mobile-menu.open { display: flex; }
    .zw-mobile-menu a, .zw-mobile-menu span {
        padding: 10px 12px;
        font-size: 14.5px;
        color: #333;
        text-decoration: none;
        border-radius: 8px;
        display: flex; align-items: center; gap: 8px;
        font-weight: 500;
        cursor: pointer;
    }
    .zw-mobile-menu a:hover { background: #EFF8F2; color: #1B4332; }
    .zw-mobile-menu .zw-mobile-login {
        margin-top: 8px;
        background: #1B4332;
        color: #fff;
        justify-content: center;
        border-radius: 10px;
        font-weight: 600;
    }
    .zw-mobile-sub {
        padding-left: 2rem !important;
        font-size: 13.5px !important;
        color: #666 !important;
    }

    @media (max-width: 768px) {
        .zw-menu { display: none; }
        .zw-login-btn { display: none; }
        .zw-hamburger { display: flex; align-items: center; }
        .zw-nav { padding: 0 1.25rem; }
    }
</style>

<nav class="zw-nav">

    {{-- ══ KIRI: Logo & Brand ══ --}}
    <a href="{{ url('/') }}" class="zw-brand">
        <div class="zw-brand-logo">
            {{-- Ganti src dengan logo kamu. Contoh: {{ asset('images/logo-zwageri.png') }} --}}
            <img src="{{ asset('images/logo-zwageri.png') }}"
                 alt="Logo Zwageri Generation"
                 onerror="this.style.display='none'">
        </div>
        <div>
            <span class="zw-brand-name">Zwageri Generation</span>
            <span class="zw-brand-sub">YIARI Ketapang</span>
        </div>
    </a>

    {{-- ══ TENGAH: Menu Navigasi ══ --}}
    <ul class="zw-menu">

        <li class="zw-menu-item">
            <a href="{{ url('/') }}"
               class="zw-menu-link {{ Request::is('/') ? 'active' : '' }}">
                Beranda
            </a>
        </li>

        <li class="zw-menu-item">
            <span class="zw-menu-link">
                Tentang
                <i class="ti ti-chevron-down zw-menu-chevron" aria-hidden="true"></i>
            </span>
            <div class="zw-dropdown">
                <a href="{{ url('/tentang') }}">
                    <i class="ti ti-leaf" aria-hidden="true"></i>Profil YIARI
                </a>
                <a href="{{ url('/tentang/tim') }}">
                    <i class="ti ti-users" aria-hidden="true"></i>Tim Kami
                </a>
            </div>
        </li>

        <li class="zw-menu-item">
            <span class="zw-menu-link">
                ASP
                <i class="ti ti-chevron-down zw-menu-chevron" aria-hidden="true"></i>
            </span>
            <div class="zw-dropdown">
                <a href="{{ url('/asp') }}">
                    <i class="ti ti-school" aria-hidden="true"></i>After School Program
                </a>
                <a href="{{ url('/asp/jadwal') }}">
                    <i class="ti ti-calendar" aria-hidden="true"></i>Jadwal Batch
                </a>
                <a href="{{ url('/asp/peserta') }}">
                    <i class="ti ti-user-check" aria-hidden="true"></i>Data Peserta
                </a>
            </div>
        </li>

        <li class="zw-menu-item">
            <a href="{{ url('/materi') }}"
               class="zw-menu-link {{ Request::is('materi*') ? 'active' : '' }}">
                Materi
            </a>
        </li>

        <li class="zw-menu-item">
            <a href="{{ url('/galeri') }}"
               class="zw-menu-link {{ Request::is('galeri*') ? 'active' : '' }}">
                Galeri
            </a>
        </li>

        <li class="zw-menu-item">
            <a href="{{ url('/artikel') }}"
               class="zw-menu-link {{ Request::is('artikel*') ? 'active' : '' }}">
                Artikel
            </a>
        </li>

    </ul>

    {{-- ══ KANAN: Login Admin ══ --}}
    <a href="{{ route('login') }}" class="zw-login-btn">
        <i class="ti ti-shield-lock" aria-hidden="true"></i>
        MASUK
    </a>

    {{-- ══ Hamburger (mobile) ══ --}}
    <button class="zw-hamburger" id="zwHamburger"
            aria-label="Toggle menu" aria-expanded="false">
        <i class="ti ti-menu-2" aria-hidden="true"></i>
    </button>

</nav>

{{-- ══ MOBILE MENU ══ --}}
<div class="zw-mobile-menu" id="zwMobileMenu" role="navigation" aria-label="Mobile navigation">
    <a href="{{ url('/') }}"><i class="ti ti-home" aria-hidden="true"></i>Beranda</a>
    <span><i class="ti ti-info-circle" aria-hidden="true"></i>Tentang</span>
    <a href="{{ url('/tentang') }}" class="zw-mobile-sub">Profil YIARI</a>
    <a href="{{ url('/tentang/tim') }}" class="zw-mobile-sub">Tim Kami</a>
    <span><i class="ti ti-school" aria-hidden="true"></i>ASP</span>
    <a href="{{ url('/asp') }}" class="zw-mobile-sub">After School Program</a>
    <a href="{{ url('/asp/jadwal') }}" class="zw-mobile-sub">Jadwal Batch</a>
    <a href="{{ url('/materi') }}"><i class="ti ti-book" aria-hidden="true"></i>Materi</a>
    <a href="{{ url('/galeri') }}"><i class="ti ti-photo" aria-hidden="true"></i>Galeri</a>
    <a href="{{ url('/artikel') }}"><i class="ti ti-article" aria-hidden="true"></i>Artikel</a>
    <a href="{{ route('login') }}" class="zw-mobile-login">
        <i class="ti ti-shield-lock" aria-hidden="true"></i>MASUK
    </a>
</div>

{{-- Tabler Icons CDN --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/tabler-icons.min.css">

<script>
(function(){
    const btn  = document.getElementById('zwHamburger');
    const menu = document.getElementById('zwMobileMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', function(){
        const open = menu.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
        btn.querySelector('i').className = open
            ? 'ti ti-x'
            : 'ti ti-menu-2';
    });
})();
</script>
