<style>
.footer {
  background: #0e2318;
  padding: 3.5rem 0 1.8rem;
  position: relative;
  overflow: hidden;
}
.footer::before {
  content: 'ZWAGERI GENERATION';
  position: absolute; bottom: -20px; right: -5px;
    font-family: 'Plus Jakarta Sans', sans-serif;
  color: rgba(255,255,255,.02); pointer-events: none;
  line-height: 1; letter-spacing: -2px;
}
.wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}
.f-grid {
  display: grid;
  grid-template-columns: 1.3fr 1fr 1.3fr;
  gap: 3rem;
}
@media(max-width:900px) { .f-grid { grid-template-columns: 1fr 1fr; gap: 2rem; } }
@media(max-width:560px) { .f-grid { grid-template-columns: 1fr; } }

.f-brand { display:flex; align-items:center; gap:12px; margin-bottom:1rem; }
.f-logo-img {
  width: 60px; height: 60px; border-radius: 50%;
  object-fit: cover; border: 2px solid #276b40;
  box-shadow: 0 3px 12px rgba(47,138,82,.35); flex-shrink: 0;
}
.f-name { font-family:'Plus Jakarta Sans', sans-serif; font-size:1.3rem; font-weight:700; color:#fff; }
.f-sub-txt {
  font-size:.56rem; color:#fff; letter-spacing:2px;
  text-transform:uppercase; display:block; margin-top:2px;
}
.f-desc { font-size:.81rem; color:rgba(255,255,255,.7); line-height:1.82; max-width:270px; margin-bottom:1rem; }
.f-socials { display:flex; gap:7px; }
.f-soc {
  width:34px; height:34px; background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.09); border-radius:9px;
  display:grid; place-items:center; color:#fff;
  text-decoration:none; font-size:.88rem; transition:all .2s;
}
.f-soc:hover { background:#276b40; border-color:#2f8a52; color:#fff; transform:translateY(-2px); }
.f-lbl {
  font-size:.6rem; font-weight:700; letter-spacing:2.5px;
  text-transform:uppercase; color:#fff; margin-bottom:.9rem; display:block;
}
.f-link {
  display:block; color:rgba(255,255,255,.75); font-size:.81rem;
  font-weight:500; text-decoration:none; padding:3px 0;
  transition:color .18s, padding-left .18s;
}
.f-link:hover { color:#fff; padding-left:6px; }
.f-ci {
  display:flex; align-items:flex-start; gap:9px;
  font-size:.8rem; color:rgba(255,255,255,.75);
  margin-bottom:.45rem; line-height:1.65;
}
.f-ci i { color:#fff; margin-top:2px; flex-shrink:0; }
.f-hr { border:none; border-top:1px solid rgba(255,255,255,.15); margin:2rem 0 1.2rem; }
.f-copy {
  font-size:.7rem; color:rgba(255,255,255,.8);
  display:flex; flex-wrap:wrap; justify-content:center; gap:.5rem;
}
</style>
<footer class="footer">
  <div class="wrap" style="position:relative;z-index:1">
    <div class="f-grid">

      <!-- KOLOM 1: Brand -->
      <div>
        <div class="f-brand">
          <img src="{{ asset('images/logo-zwageri-kotak.png') }}"
     alt="Logo Zwageri Generation"
     class="f-logo-img">
          <div>
            <div class="f-name">ZWAGERI GENERATION</div>
            <span class="f-sub-txt">YIARI Ketapang</span>
          </div>
        </div>

        <p class="f-desc">
          Zwageri Generation di bawah Yayasan Inisiasi Alam Rehabilitasi
          Indonesia Kabupaten Ketapang, Kalimantan Barat.
        </p>

        <div class="f-socials">
        <a href="https://www.instagram.com/zwageri_generation/"
        target="_blank"
        class="f-soc">
        <i class="bi bi-instagram"></i>
        </a>
        </div>

        <p style="font-size:.68rem;color:rgba(255,255,255,.7);margin-top:.7rem">
        <a href="https://www.instagram.com/zwageri_generation/"
        target="_blank"
        style="text-decoration:none;color:inherit;">
        <i class="bi bi-instagram" style="color:#fff"></i>
        @zwageri_generation
  </a>
</p>
      </div>

      <!-- KOLOM 2: Program -->
    <div>
    <span class="f-lbl">Program</span>
    <a class="f-link" href="{{ route('materi.index') }}">Materi Edukasi</a>
    <a class="f-link" href="{{ route('galeri.index') }}">Galeri Kegiatan</a>
    <a class="f-link" href="{{ route('events.index') }}">Events</a>
    <a class="f-link" href="{{ route('tentang.index') }}#prestasi">Prestasi</a>
    </div>

      <!-- KOLOM 3: Kontak -->
      <div>
        <span class="f-lbl">Kontak</span>
        <div class="f-ci">
          <i class="bi bi-geo-alt-fill"></i>
          <span>Jl Ketapang&ndash;Tanjungpura RT010, Dusun Pematang Merbau,
          Kecamatan Muara Pawan, Kabupaten Ketapang,
          Kalimantan Barat 78813.</span>
        </div>
        <div class="f-ci">
          <i class="bi bi-envelope-fill"></i>
          <span>Edukasi@yiari.id</span>
        </div>
        <div class="f-ci">
          <i class="bi bi-telephone-fill"></i>
          <span>+62 811-5700-181</span>
        </div>
        <div class="f-ci">
          <i class="bi bi-clock-fill"></i>
          <span>Senin&ndash;Jumat, 08.00&ndash;17.00 WIB</span>
        </div>
      </div>

    </div>

    <hr class="f-hr">
    <div class="f-copy">
      <span>&copy; Copyright {{ date('Y') }} Zwageri Generation by Tia Novita. All rights reserved.</span>
    </div>
  </div>
</footer>
