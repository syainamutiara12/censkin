
@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🧴</div>
        <div class="stat-label">Total Produk</div>
        <div class="stat-value">{{ $total_produk }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div class="stat-label">Total Pelanggan</div>
        <div class="stat-value">{{ $total_pelanggan }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🛍️</div>
        <div class="stat-label">Total Penjualan</div>
        <div class="stat-value">{{ $total_penjualan }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value" style="font-size:18px;">Rp {{ number_format($total_revenue,0,',','.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-title">🛍️ Penjualan Terbaru</div>
    @if($penjualan_baru->isEmpty())
        <p style="color:#aaa;font-size:14px;">Belum ada transaksi.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan_baru as $p)
                <tr>
                    <td>#{{ $p->penjualan_id }}</td>
                    <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_penjualan)->format('d M Y') }}</td>
                    <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                    <td><a href="/admin/penjualan/{{ $p->penjualan_id }}" class="btn btn-rose btn-sm">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection