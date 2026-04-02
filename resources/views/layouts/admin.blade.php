<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN Admin – @yield('title','Dashboard')</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --cream:#FAF6F1; --nude:#E8D5C4; --rose:#C8A49A;
            --brown:#8B6355; --dark:#3D2B1F; --white:#FFFFFF;
            --green:#5A8A72; --red:#C0392B; --sidebar:240px;
        }
        body { font-family:'Segoe UI',sans-serif; background:var(--cream); color:var(--dark); display:flex; min-height:100vh; }
        .sidebar { width:var(--sidebar); background:var(--dark); color:var(--white); display:flex; flex-direction:column; position:fixed; top:0;left:0;bottom:0; }
        .sidebar-brand { padding:28px 24px 20px; font-size:22px; font-weight:700; letter-spacing:2px; color:var(--nude); border-bottom:1px solid rgba(255,255,255,.1); }
        .sidebar-brand span { color:var(--rose); }
        .sidebar-role { padding:10px 24px 16px; font-size:11px; color:rgba(255,255,255,.4); letter-spacing:1px; text-transform:uppercase; }
        .sidebar nav a { display:flex; align-items:center; gap:10px; padding:13px 24px; color:rgba(255,255,255,.75); text-decoration:none; font-size:14px; transition:all .2s; }
        .sidebar nav a:hover, .sidebar nav a.active { background:rgba(255,255,255,.08); color:var(--nude); border-left:3px solid var(--rose); }
        .sidebar-footer { margin-top:auto; padding:20px 24px; border-top:1px solid rgba(255,255,255,.1); }
        .sidebar-footer form button { background:var(--rose); color:var(--white); border:none; padding:9px 18px; border-radius:6px; cursor:pointer; font-size:13px; width:100%; }
        .main { margin-left:var(--sidebar); flex:1; display:flex; flex-direction:column; }
        .topbar { background:var(--white); border-bottom:1px solid var(--nude); padding:16px 28px; display:flex; align-items:center; justify-content:space-between; }
        .topbar h1 { font-size:18px; color:var(--dark); }
        .topbar .user-info { font-size:13px; color:var(--brown); }
        .content { padding:28px; flex:1; }
        .alert { padding:12px 18px; border-radius:8px; margin-bottom:20px; font-size:14px; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .card { background:var(--white); border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,.06); margin-bottom:24px; }
        .card-title { font-size:16px; font-weight:600; color:var(--dark); margin-bottom:16px; border-bottom:2px solid var(--nude); padding-bottom:10px; }
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:28px; }
        .stat-card { background:var(--white); border-radius:12px; padding:22px 20px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .stat-card .stat-label { font-size:12px; color:var(--brown); text-transform:uppercase; letter-spacing:1px; }
        .stat-card .stat-value { font-size:28px; font-weight:700; color:var(--dark); margin:6px 0 2px; }
        .stat-card .stat-icon  { font-size:30px; float:right; opacity:.3; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { background:var(--cream); color:var(--brown); padding:10px 14px; text-align:left; font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.5px; }
        td { padding:12px 14px; border-bottom:1px solid var(--cream); }
        tr:hover td { background:#fdf9f7; }
        .btn { display:inline-block; padding:8px 18px; border-radius:7px; text-decoration:none; font-size:13px; cursor:pointer; border:none; font-weight:500; }
        .btn-primary { background:var(--brown); color:var(--white); }
        .btn-primary:hover { background:var(--dark); }
        .btn-rose    { background:var(--rose); color:var(--white); }
        .btn-rose:hover { background:#b08880; }
        .btn-danger  { background:var(--red); color:var(--white); }
        .btn-danger:hover { background:#a93226; }
        .btn-sm { padding:5px 12px; font-size:12px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:13px; font-weight:600; color:var(--brown); margin-bottom:6px; }
        .form-group input, .form-group textarea, .form-group select { width:100%; padding:10px 14px; border:1px solid var(--nude); border-radius:8px; font-size:14px; color:var(--dark); background:var(--white); transition:border .2s; }
        .form-group input:focus, .form-group textarea:focus { outline:none; border-color:var(--rose); }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .badge { padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-green { background:#d4edda; color:#155724; }
        .badge-red   { background:#f8d7da; color:#721c24; }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">CEN<span>SKIN</span></div>
    <div class="sidebar-role">Panel Admin</div>
    <nav>
        <a href="/admin/dashboard"  class="{{ request()->is('admin/dashboard')  ? 'active' : '' }}">📊 Dashboard</a>
        <a href="/admin/produk"     class="{{ request()->is('admin/produk*')    ? 'active' : '' }}">🧴 Produk</a>
        <a href="/admin/kategori"   class="{{ request()->is('admin/kategori*')  ? 'active' : '' }}">🏷️ Kategori</a>
        <a href="/admin/pelanggan"  class="{{ request()->is('admin/pelanggan*') ? 'active' : '' }}">👤 Pelanggan</a>
        <a href="/admin/penjualan"  class="{{ request()->is('admin/penjualan*') ? 'active' : '' }}">🛍️ Penjualan</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </div>
</aside>
<div class="main">
    <div class="topbar">
        <h1>@yield('title','Dashboard')</h1>
        <div class="user-info">👤 {{ auth()->user()->name }}</div>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>