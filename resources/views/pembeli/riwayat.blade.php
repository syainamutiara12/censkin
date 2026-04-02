
@extends('layouts.pembeli')
@section('title','Riwayat Pembelian')
@section('content')

<div class="page-heading">📋 Riwayat <span>Pembelian Saya</span></div>

@if($penjualan->isEmpty())
    <div style="text-align:center;padding:60px 0;">
        <div style="font-size:48px;margin-bottom:16px;">🛍️</div>
        <p style="font-size:16px;color:#aaa;">Kamu belum pernah melakukan pembelian.</p>
        <a href="/pembeli/home" style="display:inline-block;margin-top:16px;padding:10px 24px;background:var(--brown);color:#fff;border-radius:9px;text-decoration:none;font-weight:600;">Mulai Belanja</a>
    </div>
@else
    @foreach($penjualan as $p)
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.06);margin-bottom:18px;overflow:hidden;">
        <div style="background:var(--cream);padding:14px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--nude);">
            <div>
                <span style="font-size:13px;font-weight:700;color:var(--brown);">Pesanan #{{ $p->penjualan_id }}</span>
                <span style="font-size:12px;color:#aaa;margin-left:10px;">
                    {{ \Carbon\Carbon::parse($p->tanggal_penjualan)->format('d M Y') }}
                </span>
            </div>
            <span style="font-size:15px;font-weight:700;color:var(--dark);">
                Rp {{ number_format($p->total_harga, 0, ',', '.') }}
            </span>
        </div>
        <div style="padding:14px 20px;">
            @foreach($p->detail as $d)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--cream);font-size:14px;">
                <span>🧴 {{ $d->produk->nama_produk ?? '-' }} <span style="color:#aaa;">× {{ $d->jumlah_produk }}</span></span>
                <span style="font-weight:600;">Rp {{ number_format($d->sub_total, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
@endif
@endsection