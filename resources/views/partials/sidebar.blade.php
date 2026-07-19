<div class="siez-sidebar" id="sbSidebar">
  <div class="sb-header">
    <div class="sb-logo">
      <img src="{{ asset('images/logo-zwageri-bulat.png') }}" alt="Logo">
    </div>
    <div>
      <div class="sb-brand">ZWAGERI GENERATION</div>
      <div class="sb-brand-sub">YIARI Ketapang</div>
    </div>
    <button class="sb-close" onclick="closeSidebar()"><i class="ti ti-x"></i></button>
  </div>

  <nav class="sb-nav">
    <div class="sb-section-label">Menu Utama</div>

    <a href="{{ route('dashboard') }}"
       class="sb-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <i class="ti ti-dashboard"></i>Dashboard
    </a>

    <button type="button" class="sb-item {{ request()->routeIs('admin.profil.*') || request()->routeIs('admin.prestasi.*') ? 'active' : '' }}"
         onclick="toggleSub('profilSub', this)">
      <i class="ti ti-users-group"></i>Tentang Zwageri
      <i class="ti ti-chevron-down sb-caret {{ request()->routeIs('admin.profil.*') || request()->routeIs('admin.prestasi.*') ? 'open' : '' }}"></i>
    </button>
    <div class="sb-sub {{ request()->routeIs('admin.profil.*') || request()->routeIs('admin.prestasi.*') ? 'open' : '' }}"
         id="profilSub">
      <a href="{{ route('admin.profil.index') }}"
         class="sb-sub-item {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
        <i class="ti ti-users"></i>Profil Komunitas
      </a>
      <a href="{{ route('admin.prestasi.index') }}"
         class="sb-sub-item {{ request()->routeIs('admin.prestasi.*') ? 'active' : '' }}">
        <i class="ti ti-trophy"></i>Prestasi
      </a>
    </div>

    <a href="{{ route('admin.materi.index') }}"
       class="sb-item {{ request()->routeIs('admin.materi.*') ? 'active' : '' }}">
      <i class="ti ti-book"></i>Materi Edukasi
    </a>

    <a href="{{ route('admin.galeri.index') }}"
       class="sb-item {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
      <i class="ti ti-photo"></i>Galeri
    </a>

    <a href="{{ route('admin.events.index') }}"
        class="sb-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
        <i class="ti ti-calendar-event"></i>Events
    </a>

    <a href="{{ route('admin.pendaftaran.index') }}"
    class="sb-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
    <i class="ti ti-clipboard-list"></i>Pendaftaran
    </a>

    <a href="{{ route('admin.evaluasi.index') }}"
    class="sb-item {{ request()->routeIs('admin.evaluasi.*') ? 'active' : '' }}">
    <i class="ti ti-star"></i>Evaluasi
    </a>

    <a href="{{ route('admin.kontak.index') }}"
       class="sb-item {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
      <i class="ti ti-phone"></i>Kontak
    </a>

    <div class="sb-section-label">Sistem</div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="sb-item" style="color:#F0A5A5;">
        <i class="ti ti-logout"></i>Logout
      </button>
    </form>
  </nav>

  <div class="sb-user">
    <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
    <div class="sb-user-info">
      <div class="sb-user-name">{{ auth()->user()->name }}</div>
      <div class="sb-user-role">Admin</div>
    </div>
  </div>
</div>
