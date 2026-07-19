<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIEZ – @yield('title', 'Dashboard Admin')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    :root{
      --ink:#0F2A1E;
      --ink-soft:#173B29;
      --ink-line:rgba(255,255,255,.08);
      --accent:#5FBF8F;
      --accent-dim:rgba(95,191,143,.14);
      --bg:#F4F7F5;
      --surface:#FFFFFF;
      --border:#E3EBE6;
      --text:#15231C;
      --text-mid:#5B6B63;
      --text-soft:#8AA098;
      --danger:#D64545;
      --blue:#2563A8;
      --amber:#A8712B;
      --rust:#A8472B;
    }
    *{ box-sizing:border-box; margin:0; padding:0; }
    html,body{ height:100%; }
    body{
      font-family:'Plus Jakarta Sans', -apple-system, sans-serif;
      color:var(--text);
      -webkit-font-smoothing:antialiased;
    }
    a{ color:inherit; }

    .siez-app{ display:flex; height:100vh; min-height:600px; background:var(--bg); overflow:hidden; }

    /* ══════════════════ SIDEBAR ══════════════════ */
    .siez-sidebar{
      width:300px; min-width:300px; max-width:300px; flex-shrink:0;
      background:var(--ink);
      display:flex; flex-direction:column;
      overflow-y:auto;
      transition:transform .28s ease;
    }
    .siez-sidebar::-webkit-scrollbar{ width:5px; }
    .siez-sidebar::-webkit-scrollbar-thumb{ background:rgba(255,255,255,.12); border-radius:10px; }

    .sb-header{
      padding:26px 22px;
      border-bottom:1px solid var(--ink-line);
      display:flex; align-items:center; gap:11px;
    }
    .sb-logo{
      width:54px; height:54px; border-radius:50%; overflow:hidden;
      background:#fff; display:flex; align-items:center; justify-content:center;
      flex-shrink:0; border:2px solid rgba(255,255,255,.12);
    }
    .sb-logo img{ width:100%; height:100%; object-fit:cover; }
    .sb-brand{ font-size:15px; font-weight:800; color:#fff; line-height:1.3; letter-spacing:.2px; }
    .sb-brand-sub{ font-size:11px; color:rgba(255,255,255,.45); font-weight:600; letter-spacing:1.4px; text-transform:uppercase; margin-top:2px; }

    .sb-close{
      display:none; margin-left:auto; background:none; border:none;
      color:rgba(255,255,255,.6); font-size:20px; cursor:pointer; padding:4px;
    }

    .sb-nav{ flex:1; padding:18px 14px; }
    .sb-section-label{
      font-size:11.5px; font-weight:700; color:rgba(255,255,255,.32);
      letter-spacing:1.2px; padding:16px 12px 10px; text-transform:uppercase;
    }
    .sb-section-label:first-child{ padding-top:4px; }

    .sb-item{
      display:flex; align-items:center; gap:12px;
      padding:13px 14px; cursor:pointer;
      border-radius:9px; margin-bottom:2px;
      transition:background .15s, color .15s;
      color:rgba(255,255,255,.68);
      font-size:15.5px; font-weight:500;
      text-decoration:none;
      border:none; background:none; width:100%; text-align:left;
    }
    .sb-item:hover{ background:var(--ink-soft); color:#fff; }
    .sb-item.active{
      background:var(--accent-dim);
      color:var(--accent); font-weight:700;
    }
    .sb-item i{ font-size:20px; min-width:21px; }

    .sb-sub{ display:none; padding:3px 0 8px 16px; }
    .sb-sub.open{ display:block; }
    .sb-sub-item{
      padding:11px 12px 11px 34px; font-size:14.5px;
      color:rgba(255,255,255,.55); cursor:pointer;
      display:flex; align-items:center; gap:9px; text-decoration:none;
      border-radius:9px; font-weight:500;
    }
    .sb-sub-item:hover{ color:#fff; background:var(--ink-soft); }
    .sb-sub-item.active{ color:var(--accent); font-weight:700; }
    .sb-sub-item i{ font-size:16px; }

    .sb-caret{ margin-left:auto; font-size:15px; transition:transform .2s; }
    .sb-caret.open{ transform:rotate(180deg); }

    .sb-user{
      padding:18px 22px;
      border-top:1px solid var(--ink-line);
      display:flex; align-items:center; gap:11px;
    }
    .sb-avatar{
      width:42px; height:42px; border-radius:50%;
      background:var(--accent); color:var(--ink);
      display:flex; align-items:center; justify-content:center;
      font-size:13.5px; font-weight:800; flex-shrink:0;
    }
    .sb-user-info{ flex:1; min-width:0; }
    .sb-user-name{ font-size:14.5px; font-weight:700; color:#fff; }
    .sb-user-role{ font-size:12px; color:rgba(255,255,255,.42); font-weight:500; }

    .sb-overlay{
      display:none;
      position:fixed; inset:0; background:rgba(15,42,30,.45);
      z-index:998;
    }
    .sb-overlay.show{ display:block; }

    /* ══════════════════ MAIN ══════════════════ */
    .siez-main{ flex:1; display:flex; flex-direction:column; overflow:hidden; min-width:0; }

    .topbar{
      background:var(--surface);
      border-bottom:1px solid var(--border);
      padding:0 22px; height:58px;
      display:flex; align-items:center; justify-content:space-between;
      flex-shrink:0;
    }
    .topbar-left{ display:flex; align-items:center; gap:12px; }
    .topbar-hamburger{
      display:none; width:36px; height:36px; border-radius:9px;
      border:1.5px solid var(--border); background:var(--surface);
      align-items:center; justify-content:center; cursor:pointer;
      font-size:18px; color:var(--ink); flex-shrink:0;
    }
    .topbar-title{ font-size:15.5px; font-weight:800; color:var(--ink); letter-spacing:-.2px; }
    .topbar-right{ display:flex; align-items:center; gap:10px; }
    .topbar-badge{
      width:32px; height:32px; border-radius:8px;
      background:var(--bg); display:flex; align-items:center; justify-content:center;
      cursor:pointer; color:var(--ink); font-size:15px; position:relative;
      border:1px solid var(--border);
    }
    .notif-dot{
      position:absolute; top:5px; right:5px;
      width:7px; height:7px; background:var(--danger);
      border-radius:50%; border:1.5px solid #fff;
    }
    .topbar-user-name{ font-size:12.5px; color:var(--text-mid); font-weight:600; }

    .page-content{ flex:1; overflow-y:auto; padding:24px; }

    /* ══════════════════ SECTION & STAT CARDS ══════════════════ */
    .section-title{ font-size:15.5px; font-weight:800; color:var(--ink); margin-bottom:14px; letter-spacing:-.2px; }
    .stats-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:13px; margin-bottom:22px; }
    .stat-card{
      background:var(--surface); border-radius:14px; padding:16px 17px;
      border:1px solid var(--border); text-decoration:none; display:block;
      transition:box-shadow .15s, border-color .15s, transform .15s;
    }
    .stat-card:hover{ border-color:var(--accent); box-shadow:0 6px 18px rgba(15,42,30,.08); transform:translateY(-2px); }
    .stat-icon{
      width:36px; height:36px; border-radius:10px;
      display:flex; align-items:center; justify-content:center;
      margin-bottom:10px; font-size:18px;
    }
    .stat-icon.green{ background:var(--accent-dim); color:#1F7A53; }
    .stat-icon.teal { background:#DCF0EC; color:#0F6E56; }
    .stat-icon.blue { background:#E7EFF8; color:var(--blue); }
    .stat-icon.amber{ background:#F6EEE2; color:var(--amber); }
    .stat-icon.coral,.stat-icon.rust{ background:#F6E5DF; color:var(--rust); }
    .stat-num{ font-size:24px; font-weight:800; color:var(--ink); line-height:1; letter-spacing:-.4px; }
    .stat-label{ font-size:11.5px; color:var(--text-mid); margin-top:5px; font-weight:600; }
    .stat-trend{ font-size:10.5px; color:#1F7A53; margin-top:6px; display:flex; align-items:center; gap:4px; font-weight:600; }

    /* ══════════════════ CARDS ══════════════════ */
    .two-col{ display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:22px; }
    .card{ background:var(--surface); border-radius:14px; padding:18px; border:1px solid var(--border); }
    .card-title{
      font-size:13.5px; font-weight:800; color:var(--ink);
      margin-bottom:13px; display:flex; align-items:center; gap:7px;
    }
    .card-title i{ color:#1F7A53; }
    .activity-item{ display:flex; align-items:flex-start; gap:11px; padding:9px 0; border-bottom:1px solid var(--bg); }
    .activity-item:last-child{ border-bottom:none; }
    .act-dot{ width:7px; height:7px; border-radius:50%; background:#1F7A53; margin-top:6px; min-width:7px; }
    .act-text{ font-size:12.5px; color:var(--text); line-height:1.5; font-weight:500; }
    .act-time{ font-size:10.5px; color:var(--text-soft); margin-top:3px; font-weight:500; }

    /* ══════════════════ TABLE ══════════════════ */
    .table-wrap{ overflow-x:auto; }
    table.data-table{ width:100%; border-collapse:collapse; font-size:12.5px; }
    table.data-table th{
      background:var(--bg); padding:10px 14px; text-align:left;
      font-weight:700; color:var(--ink); border-bottom:1px solid var(--border); font-size:11px;
      text-transform:uppercase; letter-spacing:.4px;
    }
    table.data-table td{ padding:11px 14px; border-bottom:1px solid var(--bg); color:var(--text-mid); vertical-align:middle; }
    table.data-table tr:hover td{ background:var(--bg); }
    .badge{ display:inline-flex; align-items:center; padding:3px 10px; border-radius:20px; font-size:10.5px; font-weight:700; }
    .badge-green { background:var(--accent-dim); color:#1F7A53; }
    .badge-amber { background:#F6EEE2; color:#854f0b; }
    .badge-blue  { background:#E7EFF8; color:#2563A8; }
    .badge-purple{ background:#EFEAFB; color:#5b1fa5; }
    .badge-red   { background:#FBE4E4; color:#A8472B; }
    .badge-gray  { background:#F1F3F2; color:#5B6B63; }

    /* ══════════════════ BUTTONS ══════════════════ */
    .btn{ display:inline-flex; align-items:center; gap:6px; padding:9px 16px; border-radius:9px; font-size:12.5px; font-weight:700; text-decoration:none; border:none; cursor:pointer; transition:background .15s, transform .15s; }
    .btn-green{ background:var(--ink); color:#fff; }
    .btn-green:hover{ background:var(--ink-soft); }
    .btn-outline{ background:var(--surface); color:var(--text-mid); border:1px solid var(--border); }
    .btn-outline:hover{ background:var(--bg); }
    .btn-blue{ background:var(--blue); color:#fff; }
    .btn-blue:hover{ background:#1d4f88; }
    .icon-btn{ width:30px; height:30px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; border:none; cursor:pointer; text-decoration:none; }
    .icon-btn-gray{ background:var(--bg); color:var(--text-mid); }
    .icon-btn-gray:hover{ background:var(--border); }
    .icon-btn-blue{ background:#E7EFF8; color:var(--blue); }
    .icon-btn-blue:hover{ background:#cfe4f7; }
    .icon-btn-red{ background:#FBE4E4; color:#A8472B; }
    .icon-btn-red:hover{ background:#f5d6cc; }

    /* ══════════════════ ALERT ══════════════════ */
    .alert-success{ background:var(--accent-dim); border:1px solid var(--accent); color:#15523A; font-size:12.5px; padding:11px 15px; border-radius:9px; margin-bottom:16px; display:flex; align-items:center; gap:8px; font-weight:600; }

    /* ══════════════════ FORM ══════════════════ */
    .form-group{ margin-bottom:16px; }
    .form-label{ display:block; font-size:12.5px; font-weight:700; color:var(--text); margin-bottom:6px; }
    .form-control{ width:100%; padding:10px 13px; border:1px solid var(--border); border-radius:9px; font-size:13px; font-family:inherit; }
    .form-control:focus{ outline:none; border-color:var(--ink); box-shadow:0 0 0 3px var(--accent-dim); }
    .form-row{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .form-error{ color:#A8472B; font-size:11px; margin-top:4px; font-weight:600; }
    .header-row{ display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px; }
    .header-with-back{ display:flex; align-items:center; gap:12px; }
    .back-btn{ width:36px; height:36px; border-radius:9px; background:var(--bg); color:var(--text-mid); display:flex; align-items:center; justify-content:center; text-decoration:none; border:1px solid var(--border); }
    .back-btn:hover{ background:var(--border); }
    .page-title{ font-size:18px; font-weight:800; color:var(--ink); letter-spacing:-.3px; }
    .page-subtitle{ font-size:12px; color:var(--text-mid); margin-top:2px; font-weight:500; }
    .empty-state{ text-align:center; padding:40px 20px; color:var(--text-soft); font-size:12.5px; }
    .empty-state i{ font-size:32px; display:block; margin-bottom:8px; }

    /* ══════════════════ RESPONSIVE ══════════════════ */
    @media (max-width: 980px){
      .two-col{ grid-template-columns:1fr; }
      .stats-grid{ grid-template-columns:repeat(2,1fr); }
      .form-row{ grid-template-columns:1fr; }
    }

    @media (max-width: 768px){
      .siez-sidebar{
        position:fixed; top:0; left:0; bottom:0; z-index:999;
        transform:translateX(-100%);
        box-shadow:0 0 40px rgba(0,0,0,.25);
      }
      .siez-sidebar.open{ transform:translateX(0); }
      .sb-close{ display:block; }
      .topbar-hamburger{ display:flex; }
      .page-content{ padding:16px; }
      .stats-grid{ grid-template-columns:1fr 1fr; gap:10px; }
      .stat-card{ padding:13px 14px; }
      .stat-num{ font-size:20px; }
      .topbar{ padding:0 14px; }
      .topbar-user-name{ display:none; }
      table.data-table{ font-size:11.5px; }
      table.data-table th, table.data-table td{ padding:8px 10px; }
      .page-title{ font-size:16px; }
    }

    @media (max-width: 480px){
      .stats-grid{ grid-template-columns:1fr; }
      .section-title{ font-size:14px; }
    }
  </style>

  <script src="https://cdn.tailwindcss.com"></script>
  @stack('styles')
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

<div class="siez-app">

  <div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

  {{-- SIDEBAR --}}
  @include('partials.sidebar')

  <!-- MAIN CONTENT -->
  <div class="siez-main">
    <div class="topbar">
      <div class="topbar-left">
        <button class="topbar-hamburger" onclick="openSidebar()"><i class="ti ti-menu-2"></i></button>
        <span style="font-size:14px">👋</span>
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
      </div>
      <div class="topbar-right">
            @include('partials.notifikasi-dropdown')
        <div class="topbar-badge"><i class="ti ti-user-circle"></i></div>
        <span class="topbar-user-name">{{ auth()->user()->name }}</span>
      </div>
    </div>

    <div class="page-content">
      @yield('content')
    </div>
  </div>

</div>

<script>
  function toggleSub(id, el) {
    var sub = document.getElementById(id);
    var isOpen = sub.classList.contains('open');
    sub.classList.toggle('open');
    var caret = el.querySelector('.sb-caret');
    if (caret) caret.classList.toggle('open', !isOpen);
  }

  function openSidebar(){
    document.getElementById('sbSidebar')?.classList.add('open');
    document.getElementById('sbOverlay').classList.add('show');
  }
  function closeSidebar(){
    document.getElementById('sbSidebar')?.classList.remove('open');
    document.getElementById('sbOverlay').classList.remove('show');
  }
</script>
@stack('scripts')
</body>
</html>
