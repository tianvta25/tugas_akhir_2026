<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Materi Edukasi - Zwageri Generation</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root{
  --green-900:#0e2318;
  --green-800:#163320;
  --green-700:#1e4a2e;
  --green-600:#276b40;
  --green-500:#2f8a52;
  --green-400:#3dab69;
}

body{
    font-family:'Outfit',sans-serif;
    margin:0;
    background:#f7faf8;
}

.wrap{
    max-width:1200px;
    margin:auto;
    padding:0 20px;
}

/* NAVBAR */
#nav{
    background:#fff;
    box-shadow:0 1px 10px rgba(0,0,0,.05);
    position:sticky;
    top:0;
    z-index:999;
}

.nav-c{
    max-width:1200px;
    margin:auto;
    padding:14px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
}

.brand-logo{
    width:50px;
    height:50px;
    object-fit:cover;
}

.brand-text{
    display:flex;
    flex-direction:column;
}

.brand-name{
    font-weight:700;
    color:#2f8a52;
}

.brand-sub{
    font-size:12px;
    letter-spacing:2px;
    color:#777;
}

.nav-links{
    display:flex;
    gap:15px;
    list-style:none;
    margin:0;
    padding:0;
}

.nav-links a{
    text-decoration:none;
    color:#333;
    font-weight:600;
}

.nav-cta{
    background:#2f8a52;
    color:white !important;
    padding:10px 16px;
    border-radius:8px;
}

.hamburger{
    display:none;
}

body{
    font-family:'Outfit',sans-serif;
    background:#f7faf8;
    margin:0;
}

.wrap{
    max-width:1200px;
    margin:auto;
    padding:0 20px;
}

.section{
    padding:120px 0 80px;
}

.brand-logo{
    width:50px;
    height:50px;
    border-radius:50%;
    object-fit:cover;
}

.footer{
    background:#0e2318;
    color:white;
    padding:60px 0 20px;
    margin-top:80px;
}

.f-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr;
    gap:40px;
}

.f-brand{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:15px;
}

.f-logo-img{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
}

.f-name{
    font-weight:700;
}

.f-sub-txt{
    font-size:12px;
    color:#aee4c0;
}

.f-desc{
    color:#ccc;
    line-height:1.7;
}

.f-lbl{
    display:block;
    margin-bottom:15px;
    font-weight:700;
    color:#aee4c0;
}

.f-link{
    display:block;
    color:#ddd;
    text-decoration:none;
    margin-bottom:8px;
}

.f-link:hover{
    color:white;
}

.f-ci{
    display:flex;
    gap:10px;
    margin-bottom:12px;
    color:#ddd;
}

.f-socials{
    margin-top:15px;
}

.f-soc{
    color:white;
    font-size:22px;
}

.f-hr{
    margin:30px 0 20px;
    border:none;
    border-top:1px solid rgba(255,255,255,.1);
}

.f-copy{
    text-align:center;
    color:#bbb;
    font-size:14px;
}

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

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@stack('styles')

</head>
<body>

@include('partials.navbar')

@yield('content')

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
