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

#nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  height:var(--nav-h);
  transition:all .35s ease;
}
#nav.transparent{background:transparent}
#nav.solid{
  background:rgba(255,255,255,0.97);
  box-shadow:0 1px 0 var(--gray-200), 0 4px 20px rgba(14,35,24,.07);
}
.nav-c{
  max-width:1400px;
  margin:0 auto;
  padding:0 1.5rem;
  height:100%;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:1rem;
}
.brand{ display:flex; align-items:center; gap:10px; text-decoration:none; transition:all .3s ease; }
.brand:hover{ transform:translateY(-2px); }
.brand-logo{ width:50px; height:50px; border-radius:50%; object-fit:cover; transition:all .3s ease; }
.brand:hover .brand-logo{ transform:scale(1.08); box-shadow:0 4px 15px rgba(47,138,82,.3); }
.brand-text{ display:flex; flex-direction:column; justify-content:center; }
.brand-name{
    display:block; font-family:'Plus Jakarta Sans', sans-serif; font-size:1.3rem; font-weight:700;
    line-height:1.1; color:#3dab69; transition:all .3s ease;
}

.brand:hover .brand-name{ color:#2f8a52; }
.brand-sub{
    display:block; margin-top:3px; color:#6b7280; font-size:.8rem; font-weight:600;
    letter-spacing:2px; text-transform:uppercase; transition:all .3s ease;
}
.brand:hover .brand-sub{ color:#5fa66e; }

.nav-links{ display:flex; align-items:center; gap:2px; list-style:none; margin-left:auto; }
.nav-links > li > a{
  font-size:.95rem;font-weight:600;letter-spacing:.4px;
  padding:.48rem .88rem;border-radius:8px;
  text-decoration:none;transition:all .2s;white-space:nowrap;
  display:flex;align-items:center;gap:5px;
  color:var(--text-dark);
}
.nav-links > li > a:visited{ color:var(--text-dark); }
.nav-links > li > a:hover{background:var(--green-50);color:var(--green-700)!important}
.nav-links > li > a.active-link{color:var(--green-700)!important;background:var(--green-50)}

.nav-cta{
  background:var(--green-600)!important;color:#fff!important;
  border-radius:10px!important;
  box-shadow:0 3px 14px rgba(39,107,64,.32);
  transition:transform .2s,box-shadow .2s!important;
}
.nav-cta:hover{background:var(--green-700)!important;transform:translateY(-1px);box-shadow:0 6px 20px rgba(39,107,64,.42)!important;color:#fff!important}
.hamburger{
  display:none;width:40px;height:40px;border-radius:9px;
  border:1.5px solid var(--gray-200);background:#fff;
  cursor:pointer;color:var(--text-dark);font-size:1.1rem;
  place-items:center;transition:all .2s;
}
.hamburger.t{border-color:rgba(255,255,255,.3);background:rgba(255,255,255,.12);color:#fff}
.hamburger:hover{background:var(--green-50);border-color:var(--green-300)}

.mobile-nav{
  position:fixed;inset:var(--nav-h) 0 0 0;
  background:#fff;z-index:999;padding:1.2rem 1.5rem;
  overflow-y:auto;transform:translateX(100%);
  transition:transform .3s cubic-bezier(.16,1,.3,1);
}
.mobile-nav.open{transform:translateX(0)}
.mobile-nav a{
  display:block;padding:.7rem 1rem;color:var(--gray-600);font-size:.9rem;font-weight:600;
  text-decoration:none;border-radius:9px;margin-bottom:3px;transition:all .15s;
}
.mobile-nav a:hover{background:var(--green-50);color:var(--green-700)}
.mobile-nav .mn-sec{
  font-size:.6rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;
  color:var(--green-400);padding:.8rem .5rem .3rem;display:block;
}

@media(max-width:991px){
  .nav-links{ display:none; }
  .hamburger{ display:grid; }
}

.btn-green{
  display:inline-flex;align-items:center;gap:6px;
  background:var(--green-600);color:#fff;
  padding:10px 18px;border-radius:10px;font-size:.85rem;font-weight:700;
  text-decoration:none;border:none;transition:all .2s;
}
.btn-green:hover{ background:var(--green-700); color:#fff; }
</style>

<nav id="nav" class="solid">
<div class="nav-c">
    <a href="{{ url('/') }}" class="brand">
      <img src="{{ asset('images/logo-zwageri-bulat.png') }}"
           alt="Logo Zwageri"
           class="brand-logo">
      <div class="brand-text">
        <span class="brand-name">ZWAGERI GENERATION</span>
        <span class="brand-sub">YIARI KETAPANG</span>
      </div>
    </a>
    <ul class="nav-links">
      <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active-link' : '' }}">Beranda</a></li>
      <li><a href="{{ route('tentang.index') }}" class="{{ request()->is('tentang*') ? 'active-link' : '' }}">Tentang</a></li>
      <li><a href="{{ route('asp.index') }}" class="{{ request()->is('asp*') ? 'active-link' : '' }}">ASP</a></li>
      <li><a href="{{ route('materi.index') }}" class="{{ request()->is('materi*') ? 'active-link' : '' }}">Materi</a></li>
      <li><a href="{{ route('galeri.index') }}" class="{{ request()->is('galeri*') ? 'active-link' : '' }}">Galeri</a></li>
      <li><a href="{{ route('events.index') }}" class="{{ request()->is('events*') ? 'active-link' : '' }}">Events</a></li>
      <li><a href="{{ route('prestasi.index') }}" class="{{ request()->is('prestasi*') ? 'active-link' : '' }}">Prestasi</a></li>
    </ul>
    <button class="hamburger" id="ham"><i class="bi bi-list"></i></button>
</div>
</nav>

<div class="mobile-nav" id="mnav">
  <span class="mn-sec">Menu Utama</span>
  <a href="{{ url('/') }}">Beranda</a>
  <a href="{{ route('tentang.index') }}">Tentang</a>
  <a href="{{ route('asp.index') }}">ASP</a>
  <a href="{{ route('materi.index') }}">Materi Edukasi</a>
  <a href="{{ route('galeri.index') }}">Galeri Kegiatan</a>
  <a href="{{ route('events.index') }}">Events</a>
  <a href="{{ route('prestasi.index') }}">Prestasi</a>
  <div style="margin-top:1.5rem">
    </a>
  </div>
</div>

<script>
(function(){
  const nav = document.getElementById('nav');
  const ham = document.getElementById('ham');
  const mnav = document.getElementById('mnav');
  let mOpen = false;

  ham.addEventListener('click', () => {
    mOpen = !mOpen;
    mnav.classList.toggle('open', mOpen);
    ham.innerHTML = mOpen ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>';
    document.body.style.overflow = mOpen ? 'hidden' : '';
  });

  mnav.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      mOpen = false;
      mnav.classList.remove('open');
      ham.innerHTML = '<i class="bi bi-list"></i>';
      document.body.style.overflow = '';
    });
  });
})();
</script>
