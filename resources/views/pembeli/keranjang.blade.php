
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN – Keranjang</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        :root { --cream:#FAF6F1;--nude:#E8D5C4;--rose:#C8A49A;--brown:#8B6355;--dark:#3D2B1F;--white:#FFFFFF; }
        body { font-family:'Segoe UI',sans-serif; background:var(--cream); color:var(--dark); }

        nav {
            background:var(--white); border-bottom:1px solid var(--nude);
            padding:0 32px; display:flex; align-items:center;
            justify-content:space-between; height:64px;
            position:sticky; top:0; z-index:100;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }
        .nav-brand { font-size:22px; font-weight:700; letter-spacing:3px; }
        .nav-brand span { color:var(--rose); }
        .nav-right { display:flex; gap:6px; align-items:center; }
        .nav-right a, .nav-right button {
            text-decoration:none; color:var(--brown); padding:8px 14px;
            border-radius:8px; font-size:14px; font-weight:500;
            background:none; border:none; cursor:pointer;
        }
        .nav-right a:hover { background:var(--cream); }
        .btn-logout { background:var(--rose) !important; color:#fff !important; border-radius:8px !important; }

        .container { max-width:900px; margin:0 auto; padding:32px 20px; }
        .page-title { font-size:22px; font-weight:700; margin-bottom:24px; }
        .page-title span { color:var(--rose); }

        .alert { padding:12px 18px; border-radius:8px; margin-bottom:18px; font-size:14px; }
        .alert-success { background:#d4edda; color:#155724; }
        .alert-error   { background:#f8d7da; color:#721c24; }

        /* Layout */
        .cart-layout { display:grid; grid-template-columns:1fr 300px; gap:24px; align-items:start; }

        /* Cart Items */
        .cart-items { background:var(--white); border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.06); overflow:hidden; }
        .cart-header { padding:16px 22px; border-bottom:1px solid var(--nude); font-weight:700; font-size:14px; color:var(--brown); }
        .cart-item { display:flex; align-items:center; gap:16px; padding:16px 22px; border-bottom:1px solid var(--cream); }
        .cart-item:last-child { border-bottom:none; }
        .item-img {
            width:70px; height:70px; border-radius:10px; flex-shrink:0;
            background:linear-gradient(135deg,var(--nude),var(--rose));
            display:flex; align-items:center; justify-content:center;
            font-size:28px; overflow:hidden;
        }
        .item-img img { width:100%; height:100%; object-fit:cover; border-radius:10px; }
        .item-info { flex:1; }
        .item-name { font-size:15px; font-weight:600; margin-bottom:4px; }
        .item-price { font-size:13px; color:var(--brown); }
        .item-qty { display:flex; align-items:center; gap:8px; margin-top:10px; }
        .qty-form { display:flex; align-items:center; gap:6px; }
        .qty-input {
            width:56px; padding:6px 8px; border:1.5px solid var(--nude);
            border-radius:7px; text-align:center; font-size:14px; font-weight:600;
        }
        .btn-update {
            padding:6px 12px; background:var(--nude); color:var(--brown);
            border:none; border-radius:7px; font-size:12px; cursor:pointer; font-weight:600;
        }
        .btn-update:hover { background:var(--rose); color:#fff; }
        .btn-hapus {
            padding:6px 10px; background:#fee; color:#c0392b;
            border:1px solid #fcc; border-radius:7px; font-size:12px; cursor:pointer;
        }
        .btn-hapus:hover { background:#fdd; }
        .item-subtotal { font-size:15px; font-weight:700; color:var(--dark); white-space:nowrap; }

        /* Summary */
        .cart-summary { background:var(--white); border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.06); padding:24px; }
        .summary-title { font-size:16px; font-weight:700; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid var(--nude); }
        .summary-row { display:flex; justify-content:space-between; font-size:14px; margin-bottom:10px; color:#666; }
        .summary-total { display:flex; justify-content:space-between; font-size:18px; font-weight:700; margin-top:14px; padding-top:14px; border-top:2px solid var(--nude); }
        .btn-checkout {
            width:100%; padding:14px; background:var(--brown); color:#fff;
            border:none; border-radius:10px; font-size:16px; font-weight:700;
            cursor:pointer; margin-top:18px; transition:background .2s;
        }
        .btn-checkout:hover { background:var(--dark); }
        .btn-lanjut-belanja {
            display:block; text-align:center; margin-top:12px;
            font-size:13px; color:var(--brown); text-decoration:none;
        }

        /* Empty */
        .empty-cart { text-align:center; padding:60px 0; }
        .empty-cart .emoji { font-size:56px; margin-bottom:16px; }
        .empty-cart p { color:#aaa; font-size:15px; margin-bottom:20px; }
        .empty-cart a { padding:11px 28px; background:var(--brown); color:#fff; border-radius:9px; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">CEN<span>SKIN</span></div>
    <div class="nav-right">
        <a href="/pembeli/home">🏠 Toko</a>
        <a href="/pembeli/keranjang" style="background:var(--cream);">🛒 Keranjang</a>
        <a href="/pembeli/riwayat">📋 Riwayat</a>
        <form method="POST" action="/logout" style="margin:0">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="page-title">🛒 Keranjang <span>Belanja</span></div>

    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @if($keranjang->isEmpty())
        <div class="empty-cart">
            <div class="emoji">🛒</div>
            <p>Keranjang kamu masih kosong.</p>
            <a href="/pembeli/home">Mulai Belanja</a>
        </div>
    @else
    <div class="cart-layout">
        {{-- ITEMS --}}
        <div class="cart-items">
            <div class="cart-header">{{ $keranjang->count() }} produk di keranjang</div>
            @foreach($keranjang as $item)
            <div class="cart-item">
                <div class="item-img">
                    @if($item->produk->foto && file_exists(public_path('storage/' . $item->produk->foto)))
                        <img src="{{ asset('storage/' . $item->produk->foto) }}" alt="">
                    @else
                        🧴
                    @endif
                </div>
                <div class="item-info">
                    <div class="item-name">{{ $item->produk->nama_produk }}</div>
                    <div class="item-price">Rp {{ number_format($item->produk->harga, 0, ',', '.') }} / pcs</div>
                    <div class="item-qty">
                        <form method="POST" action="/pembeli/keranjang/update/{{ $item->id }}" class="qty-form">
                            @csrf
                            <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $item->produk->stok }}" class="qty-input">
                            <button type="submit" class="btn-update">Update</button>
                        </form>
                        <form method="POST" action="/pembeli/keranjang/hapus/{{ $item->id }}">
                            @csrf
                            <button type="submit" class="btn-hapus" onclick="return confirm('Hapus item ini?')">🗑 Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="item-subtotal">Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}</div>
            </div>
            @endforeach
        </div>

        {{-- SUMMARY --}}
        <div class="cart-summary">
            <div class="summary-title">📋 Ringkasan</div>
            @foreach($keranjang as $item)
            <div class="summary-row">
                <span>{{ Str::limit($item->produk->nama_produk, 20) }} ×{{ $item->jumlah }}</span>
                <span>Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <form method="POST" action="/pembeli/keranjang/checkout" onsubmit="return confirm('Konfirmasi checkout semua item?')">
                @csrf
                <button type="submit" class="btn-checkout">✅ Checkout Sekarang</button>
            </form>
            <a href="/pembeli/home" class="btn-lanjut-belanja">← Lanjut belanja</a>
        </div>
    </div>
    @endif
</div>

</body>
</html>