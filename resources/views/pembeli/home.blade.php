
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN – Toko</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --cream:#FAF6F1; --nude:#E8D5C4; --rose:#C8A49A;
            --brown:#8B6355; --dark:#3D2B1F; --white:#FFFFFF;
        }
        body { font-family:'Segoe UI',sans-serif; background:var(--cream); color:var(--dark); }

        /* ── Navbar ── */
        nav {
            background:var(--white); border-bottom:1px solid var(--nude);
            padding:0 32px; display:flex; align-items:center;
            justify-content:space-between; height:64px;
            position:sticky; top:0; z-index:100;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }
        .nav-brand { font-size:22px; font-weight:700; letter-spacing:3px; color:var(--dark); }
        .nav-brand span { color:var(--rose); }
        .nav-right { display:flex; gap:6px; align-items:center; }
        .nav-right a, .nav-right button {
            text-decoration:none; color:var(--brown); padding:8px 14px;
            border-radius:8px; font-size:14px; font-weight:500;
            background:none; border:none; cursor:pointer; transition:all .2s;
        }
        .nav-right a:hover, .nav-right button:hover { background:var(--cream); color:var(--dark); }
        .cart-btn {
            position:relative; background:var(--cream) !important;
            border:1px solid var(--nude) !important;
        }
        .cart-badge {
            position:absolute; top:-6px; right:-6px;
            background:var(--rose); color:#fff;
            font-size:11px; font-weight:700;
            width:20px; height:20px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
        }
        .btn-logout { background:var(--rose) !important; color:#fff !important; }
        .btn-logout:hover { background:var(--brown) !important; }

        /* ── Layout ── */
        .page-wrap { display:flex; max-width:1200px; margin:0 auto; padding:28px 20px; gap:24px; }

        /* ── Sidebar Kategori ── */
        .sidebar {
            width: 220px;
            flex-shrink: 0;
        }
        .sidebar-card {
            background:var(--white); border-radius:14px;
            padding:20px; box-shadow:0 2px 8px rgba(0,0,0,.06);
            position:sticky; top:84px;
        }
        .sidebar-title { font-size:13px; font-weight:700; color:var(--brown); text-transform:uppercase; letter-spacing:1px; margin-bottom:14px; }
        .kat-list { list-style:none; }
        .kat-list li { margin-bottom:4px; }
        .kat-list a {
            display:flex; justify-content:space-between; align-items:center;
            padding:9px 12px; border-radius:8px; text-decoration:none;
            font-size:14px; color:var(--dark); transition:all .2s;
        }
        .kat-list a:hover { background:var(--cream); }
        .kat-list a.active { background:var(--nude); color:var(--brown); font-weight:600; }
        .kat-list .kat-count { font-size:11px; color:#aaa; background:var(--cream); padding:2px 7px; border-radius:10px; }

        /* ── Main Content ── */
        .main { flex:1; min-width:0; }

        /* ── Search bar ── */
        .search-bar {
            display:flex; gap:10px; margin-bottom:22px;
        }
        .search-bar input {
            flex:1; padding:10px 16px;
            border:1.5px solid var(--nude); border-radius:10px;
            font-size:14px; color:var(--dark); background:var(--white);
        }
        .search-bar input:focus { outline:none; border-color:var(--rose); }
        .search-bar button {
            padding:10px 20px; background:var(--brown); color:#fff;
            border:none; border-radius:10px; cursor:pointer; font-size:14px; font-weight:600;
        }

        /* ── Heading ── */
        .section-heading { font-size:20px; font-weight:700; margin-bottom:18px; }
        .section-heading span { color:var(--rose); }

        /* ── Product Grid ── */
        .product-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:18px; }
        .product-card {
            background:var(--white); border-radius:14px; overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,.07); transition:transform .2s, box-shadow .2s;
        }
        .product-card:hover { transform:translateY(-4px); box-shadow:0 6px 20px rgba(0,0,0,.12); }
        .product-img {
            width:100%; height:170px;
            background:linear-gradient(135deg,var(--nude) 0%,var(--rose) 100%);
            display:flex; align-items:center; justify-content:center;
            overflow:hidden;
        }
        .product-img img { width:100%; height:100%; object-fit:cover; }
        .product-img .emoji-fallback { font-size:52px; }
        .product-body { padding:14px; }
        .product-kat { font-size:11px; color:var(--rose); font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
        .product-name { font-size:14px; font-weight:600; color:var(--dark); margin-bottom:6px; line-height:1.4; }
        .product-price { font-size:16px; font-weight:700; color:var(--brown); margin-bottom:4px; }
        .product-stok { font-size:11px; color:#aaa; margin-bottom:12px; }
        .btn-group { display:flex; gap:6px; }
        .btn-keranjang {
            flex:1; padding:8px 4px; background:var(--nude); color:var(--brown);
            border:none; border-radius:7px; font-size:12px; font-weight:600;
            cursor:pointer; transition:background .2s; text-align:center;
        }
        .btn-keranjang:hover { background:var(--rose); color:#fff; }
        .btn-beli {
            flex:1; padding:8px 4px; background:var(--brown); color:#fff;
            border:none; border-radius:7px; font-size:12px; font-weight:600;
            cursor:pointer; transition:background .2s; text-align:center; text-decoration:none;
            display:flex; align-items:center; justify-content:center;
        }
        .btn-beli:hover { background:var(--dark); }

        /* ── Alert ── */
        .alert { padding:12px 18px; border-radius:8px; margin-bottom:18px; font-size:14px; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }

        /* Empty state */
        .empty-state { text-align:center; padding:60px 0; color:#aaa; }
        .empty-state .emoji { font-size:48px; margin-bottom:12px; }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">CEN<span>SKIN</span></div>
    <div class="nav-right">
        <a href="/pembeli/home">🏠 Toko</a>
        <a href="/pembeli/keranjang" class="cart-btn">
            🛒 Keranjang
            @if($jumlahKeranjang > 0)
                <span class="cart-badge">{{ $jumlahKeranjang }}</span>
            @endif
        </a>
        <a href="/pembeli/riwayat">📋 Riwayat</a>
        <form method="POST" action="/logout" style="margin:0">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="page-wrap">

    {{-- SIDEBAR KATEGORI --}}
    <aside class="sidebar">
        <div class="sidebar-card">
            <div class="sidebar-title">🏷️ Kategori</div>
            <ul class="kat-list">
                <li>
                    <a href="/pembeli/home" class="{{ !$kategoriAktif ? 'active' : '' }}">
                        Semua Produk
                        <span class="kat-count">{{ $produk->count() }}</span>
                    </a>
                </li>
                @foreach($kategoriList as $kat)
                <li>
                    <a href="/pembeli/home?kategori={{ $kat->kategori_id }}"
                       class="{{ $kategoriAktif == $kat->kategori_id ? 'active' : '' }}">
                        {{ $kat->nama_kategori }}
                        <span class="kat-count">{{ $kat->produk_count }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
            @if($kategoriList->isEmpty())
                <p style="font-size:12px;color:#bbb;margin-top:8px;">Belum ada kategori.</p>
            @endif
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="main">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        {{-- Search --}}
        <form method="GET" action="/pembeli/home" class="search-bar">
            @if($kategoriAktif)
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
            @endif
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="🔍 Cari produk...">
            <button type="submit">Cari</button>
        </form>

        <div class="section-heading">
            🌿 Katalog <span>CENSKIN</span>
            <span style="font-size:14px;font-weight:400;color:#aaa;margin-left:8px;">
                Halo, {{ auth()->user()->name }}!
            </span>
        </div>

        @if($produk->isEmpty())
            <div class="empty-state">
                <div class="emoji">😔</div>
                <p>Produk tidak ditemukan.</p>
            </div>
        @else
        <div class="product-grid">
            @foreach($produk as $p)
            <div class="product-card">
                <div class="product-img">
                    @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                        <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama_produk }}">
                    @else
                        <span class="emoji-fallback">🧴</span>
                    @endif
                </div>
                <div class="product-body">
                    @if($p->kategori)
                        <div class="product-kat">{{ $p->kategori->nama_kategori }}</div>
                    @endif
                    <div class="product-name">{{ $p->nama_produk }}</div>
                    <div class="product-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                    <div class="product-stok">Stok: {{ $p->stok }} pcs</div>
                    <div class="btn-group">
                        {{-- Tambah ke keranjang --}}
                        <form method="POST" action="/pembeli/keranjang/tambah" style="flex:1">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $p->produk_id }}">
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" class="btn-keranjang" style="width:100%">🛒 Keranjang</button>
                        </form>
                        {{-- Beli langsung --}}
                        <a href="/pembeli/checkout?produk_id={{ $p->produk_id }}&qty=1" class="btn-beli">⚡ Beli</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

</body>
</html>