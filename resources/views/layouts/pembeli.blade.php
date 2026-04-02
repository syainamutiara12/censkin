
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN – @yield('title','Toko')</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --cream:  #FAF6F1;
            --nude:   #E8D5C4;
            --rose:   #C8A49A;
            --brown:  #8B6355;
            --dark:   #3D2B1F;
            --white:  #FFFFFF;
            --green:  #5A8A72;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        /* ── Navbar ── */
        nav {
            background: var(--white);
            border-bottom: 1px solid var(--nude);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }
        .nav-brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 3px;
            color: var(--dark);
        }
        .nav-brand span { color: var(--rose); }
        .nav-links { display:flex; gap:6px; align-items:center; }
        .nav-links a {
            text-decoration: none;
            color: var(--brown);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
        }
        .nav-links a:hover,
        .nav-links a.active {
            background: var(--cream);
            color: var(--dark);
        }
        .nav-links .btn-logout {
            background: var(--rose);
            color: var(--white) !important;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        .nav-links .btn-logout:hover { background: var(--brown); }

        /* ── Content ── */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* ── Alert ── */
        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }

        /* ── Product cards ── */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 22px;
        }
        .product-card {
            background: var(--white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0,0,0,.12);
        }
        .product-img {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, var(--nude) 0%, var(--rose) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 52px;
        }
        .product-body { padding: 16px; }
        .product-name { font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 6px; }
        .product-price { font-size: 16px; font-weight: 700; color: var(--brown); margin-bottom: 4px; }
        .product-stok  { font-size: 12px; color: #888; margin-bottom: 14px; }
        .product-body .btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 9px;
            background: var(--brown);
            color: var(--white);
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background .2s;
        }
        .product-body .btn:hover { background: var(--dark); }

        /* ── Table ── */
        table { width:100%; border-collapse:collapse; font-size:14px; background:var(--white); border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        th { background: var(--cream); color: var(--brown); padding:12px 16px; text-align:left; font-weight:600; font-size:12px; text-transform:uppercase; }
        td { padding:13px 16px; border-bottom:1px solid var(--cream); }

        /* ── Form ── */
        .form-card {
            background: var(--white);
            border-radius: 14px;
            padding: 32px;
            max-width: 520px;
            margin: 0 auto;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
        }
        .form-card h2 { font-size:20px; color:var(--dark); margin-bottom:24px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:13px; font-weight:600; color:var(--brown); margin-bottom:6px; }
        .form-group input, .form-group select {
            width:100%; padding:10px 14px;
            border:1px solid var(--nude); border-radius:8px;
            font-size:14px; color:var(--dark); background:var(--white);
        }
        .form-group input:focus { outline:none; border-color:var(--rose); }
        .btn-full {
            width:100%; padding:12px;
            background:var(--brown); color:var(--white);
            border:none; border-radius:9px; font-size:15px; font-weight:600;
            cursor:pointer; transition: background .2s;
        }
        .btn-full:hover { background:var(--dark); }

        /* ── Page heading ── */
        .page-heading { font-size:22px; font-weight:700; color:var(--dark); margin-bottom:22px; }
        .page-heading span { color:var(--rose); }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">CEN<span>SKIN</span></div>
    <div class="nav-links">
        <a href="/pembeli/home"    class="{{ request()->is('pembeli/home')    ? 'active' : '' }}">🏠 Toko</a>
        <a href="/pembeli/riwayat" class="{{ request()->is('pembeli/riwayat') ? 'active' : '' }}">📋 Riwayat</a>
        <form method="POST" action="/logout" style="margin:0">
            @csrf
            <button type="submit" class="btn-logout nav-links a">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>