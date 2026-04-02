
@extends('layouts.pembeli')
@section('title','Checkout')
@section('content')

<div class="form-card">
    <h2>🛍️ Konfirmasi Pembelian</h2>

    <div style="background:var(--cream);border-radius:10px;padding:18px;margin-bottom:24px;">
        <div style="font-size:13px;color:var(--brown);font-weight:600;margin-bottom:8px;">DETAIL PRODUK</div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span style="font-size:15px;font-weight:600;">{{ $produk->nama_produk }}</span>
        </div>
        <div style="font-size:18px;font-weight:700;color:var(--brown);">
            Rp {{ number_format($produk->harga, 0, ',', '.') }} <span style="font-size:13px;font-weight:400;color:#888;">/ pcs</span>
        </div>
        <div style="font-size:12px;color:#aaa;margin-top:4px;">Stok tersedia: {{ $produk->stok }}</div>
    </div>

    <form method="POST" action="/pembeli/beli">
        @csrf
        <input type="hidden" name="produk_id" value="{{ $produk->produk_id }}">

        <div class="form-group">
            <label>Jumlah Pembelian</label>
            <input type="number" name="qty" value="{{ $qty }}" min="1" max="{{ $produk->stok }}" required
                   oninput="hitungTotal(this.value)">
        </div>

        <div style="background:var(--nude);border-radius:10px;padding:16px;margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:14px;color:var(--brown);font-weight:600;">TOTAL HARGA</span>
                <span id="total-display" style="font-size:20px;font-weight:700;color:var(--dark);">
                    Rp {{ number_format($produk->harga * $qty, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <button type="submit" class="btn-full">✅ Konfirmasi Pembelian</button>
        <a href="/pembeli/home" style="display:block;text-align:center;margin-top:14px;font-size:13px;color:#888;text-decoration:none;">← Kembali ke toko</a>
    </form>
</div>

<script>
const harga = {{ $produk->harga }};
function hitungTotal(qty) {
    const total = harga * (parseInt(qty) || 0);
    document.getElementById('total-display').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endsection