
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENSKIN – Login</title>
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
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }

        /* ── LOGIN CARD ── */
        .login-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 860px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            margin-bottom: 40px;
        }
        .panel-left {
            background: linear-gradient(160deg, var(--dark) 0%, var(--brown) 100%);
            padding: 60px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--white);
        }
        .panel-left .brand { font-size:36px; font-weight:700; letter-spacing:4px; margin-bottom:14px; }
        .panel-left .brand span { color: var(--rose); }
        .panel-left p { font-size:14px; color:rgba(255,255,255,.65); line-height:1.8; }
        .panel-left .emoji-row { font-size:32px; margin-bottom:24px; }

        .panel-right { background: var(--white); padding: 52px 48px; }
        .panel-right h2 { font-size:24px; font-weight:700; color:var(--dark); margin-bottom:6px; }
        .panel-right .sub { font-size:13px; color:#999; margin-bottom:32px; }

        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--brown); letter-spacing:.5px; text-transform:uppercase; margin-bottom:7px; }
        .form-group input {
            width:100%; padding:12px 16px;
            border: 1.5px solid var(--nude); border-radius:10px;
            font-size:14px; color:var(--dark); transition:border .2s;
        }
        .form-group input:focus { outline:none; border-color:var(--rose); }
        .btn-submit {
            width:100%; padding:13px; background:var(--dark); color:var(--white);
            border:none; border-radius:10px; font-size:15px; font-weight:700;
            cursor:pointer; transition:background .2s; margin-top:6px;
        }
        .btn-submit:hover { background:var(--brown); }
        .link-row { text-align:center; margin-top:20px; font-size:13px; color:#888; }
        .link-row a { color:var(--brown); font-weight:600; text-decoration:none; }
        .alert-error { background:#f8d7da; color:#721c24; padding:10px 14px; border-radius:8px; font-size:13px; margin-bottom:18px; }

        /* ── FAQ ── */
        .faq-section {
            width: 860px;
            background: var(--white);
            border-radius: 20px;
            padding: 36px 48px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }
        .faq-section h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .faq-section .faq-sub {
            font-size: 13px;
            color: #aaa;
            margin-bottom: 24px;
        }
        .faq-item {
            border-bottom: 1px solid var(--nude);
            padding: 0;
        }
        .faq-item:last-child { border-bottom: none; }
        .faq-question {
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            padding: 16px 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-question:hover { color: var(--brown); }
        .faq-question .arrow {
            font-size: 18px;
            transition: transform .3s;
            color: var(--rose);
        }
        .faq-question.open .arrow { transform: rotate(180deg); }
        .faq-answer {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            max-height: 0;
            overflow: hidden;
            transition: max-height .35s ease, padding .3s;
            padding: 0;
        }
        .faq-answer.open {
            max-height: 200px;
            padding-bottom: 16px;
        }
    </style>
</head>
<body>

<!-- LOGIN CARD -->
<div class="login-wrap">
    <div class="panel-left">
        <div class="emoji-row">🌿✨💆</div>
        <div class="brand">CEN<span>SKIN</span></div>
        <p>Selamat datang kembali!<br>Masuk untuk melanjutkan pengalaman belanja skincare terbaik kamu.</p>
    </div>
    <div class="panel-right">
        <h2>Masuk Akun</h2>
        <p class="sub">Masukkan email dan password kamu</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Masuk →</button>
        </form>

        <div class="link-row">
            Belum punya akun? <a href="/register">Daftar sekarang</a>
        </div>
    </div>
</div>

<!-- FAQ SECTION -->
<div class="faq-section">
    <h3>❓ Pertanyaan yang Sering Ditanyakan</h3>
    <p class="faq-sub">Temukan jawaban atas pertanyaan umum seputar CENSKIN</p>

    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            Apa itu CENSKIN?
            <span class="arrow">▾</span>
        </button>
        <div class="faq-answer">
            CENSKIN adalah toko skincare online yang menyediakan berbagai produk perawatan kulit pilihan dengan harga terjangkau. Kami menyediakan produk mulai dari cleanser, toner, serum, hingga moisturizer.
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            Bagaimana cara membeli produk?
            <span class="arrow">▾</span>
        </button>
        <div class="faq-answer">
            Setelah login, kamu bisa memilih produk di halaman toko lalu klik "Tambah ke Keranjang" atau langsung "Beli Sekarang". Konfirmasi jumlah pembelian, lalu checkout.
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            Apakah saya perlu membuat akun untuk berbelanja?
            <span class="arrow">▾</span>
        </button>
        <div class="faq-answer">
            Ya, kamu perlu membuat akun pembeli terlebih dahulu. Proses registrasi mudah dan gratis. Klik "Daftar sekarang" di atas untuk membuat akun baru.
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            Bisakah saya melihat riwayat pembelian saya?
            <span class="arrow">▾</span>
        </button>
        <div class="faq-answer">
            Tentu! Setelah login sebagai pembeli, kamu bisa melihat semua riwayat transaksi di menu "Riwayat" di bagian atas halaman toko.
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            Apakah data saya aman?
            <span class="arrow">▾</span>
        </button>
        <div class="faq-answer">
            Ya, data kamu tersimpan dengan aman. Password disimpan dalam bentuk terenkripsi dan tidak ada pihak lain yang bisa mengaksesnya.
        </div>
    </div>
</div>

<script>
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const isOpen = btn.classList.contains('open');

    // Tutup semua
    document.querySelectorAll('.faq-question').forEach(q => q.classList.remove('open'));
    document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));

    // Buka yang diklik (kalau sebelumnya tertutup)
    if (!isOpen) {
        btn.classList.add('open');
        answer.classList.add('open');
    }
}
</script>
</body>
</html>