
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN – Daftar</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --cream:#FAF6F1; --nude:#E8D5C4; --rose:#C8A49A;
            --brown:#8B6355; --dark:#3D2B1F; --white:#FFFFFF;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--cream) 0%, var(--nude) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }
        .wrapper {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            width: 900px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
        }
        .panel-left {
            background: linear-gradient(160deg, var(--brown) 0%, var(--dark) 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--white);
        }
        .panel-left .brand { font-size:32px; font-weight:700; letter-spacing:4px; margin-bottom:14px; }
        .panel-left .brand span { color:var(--rose); }
        .panel-left p { font-size:13px; color:rgba(255,255,255,.65); line-height:1.8; }
        .panel-left ul { margin-top:20px; list-style:none; }
        .panel-left ul li { font-size:13px; color:rgba(255,255,255,.75); padding:5px 0; }

        .panel-right {
            background: var(--white);
            padding: 44px 48px;
        }
        .panel-right h2 { font-size:22px; font-weight:700; color:var(--dark); margin-bottom:4px; }
        .panel-right .sub { font-size:13px; color:#999; margin-bottom:26px; }

        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--brown); letter-spacing:.5px; text-transform:uppercase; margin-bottom:6px; }
        .form-group input, .form-group textarea {
            width:100%; padding:10px 14px;
            border:1.5px solid var(--nude); border-radius:9px;
            font-size:14px; color:var(--dark);
            transition:border .2s;
        }
        .form-group input:focus, .form-group textarea:focus { outline:none; border-color:var(--rose); }
        .form-group textarea { resize:vertical; min-height:70px; }

        .btn-submit {
            width:100%; padding:13px;
            background:var(--dark); color:var(--white);
            border:none; border-radius:10px;
            font-size:15px; font-weight:700;
            cursor:pointer; transition:background .2s;
        }
        .btn-submit:hover { background:var(--brown); }

        .link-row { text-align:center; margin-top:18px; font-size:13px; color:#888; }
        .link-row a { color:var(--brown); font-weight:600; text-decoration:none; }

        .alert-error { background:#f8d7da; color:#721c24; padding:10px 14px; border-radius:8px; font-size:13px; margin-bottom:16px; }
        .field-error { color:#c0392b; font-size:11px; margin-top:3px; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="panel-left">
        <div class="brand">CEN<span>SKIN</span></div>
        <p>Bergabung dengan ribuan pengguna CENSKIN dan temukan produk skincare terbaik untuk kulitmu.</p>
        <ul>
            <li>🌿 Produk skincare pilihan</li>
            <li>✨ Harga terjangkau</li>
            <li>📦 Pembelian mudah & cepat</li>
            <li>📋 Riwayat transaksi lengkap</li>
        </ul>
    </div>
    <div class="panel-right">
        <h2>Buat Akun Baru</h2>
        <p class="sub">Isi data diri kamu untuk mendaftar sebagai pembeli</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" required>
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kamu.com" required>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" placeholder="Jl. ....">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 6 karakter" required>
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar Sekarang →</button>
        </form>

        <div class="link-row">
            Sudah punya akun? <a href="/login">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>