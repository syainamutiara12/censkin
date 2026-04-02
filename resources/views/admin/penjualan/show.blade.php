
@extends('layouts.admin')
@section('title','Detail Penjualan')
@section('content')

<a href="/admin/penjualan" class="btn" style="background:#ddd;color:#555;margin-bottom:20px;display:inline-block;">← Kembali</a>

<div class="card">
    <div class="card-title">📄 Detail Penjualan #{{ $penjualan->penjualan_id }}</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
        <div>
            <p style="font-size:12px;color:var(--brown);font-weight:600;margin-bottom:4px;">PELANGGAN</p>
            <p style="font-size:15px;">{{ $penjualan->pelanggan->nama_pelanggan ?? '-' }}</p>
            <p style="font-size:13px;color:#888;">{{ $penjualan->pelanggan->nomor_telepon ?? '' }}</p>
            <p style="font-size:13px;color:#888;">{{ $penjualan->pelanggan->alamat ?? '' }}</p>
        </div>
        <div>
            <p style="font-size:12px;color:var(--brown);font-weight:600;margin-bottom:4px;">TANGGAL PENJUALAN</p>
            <p style="font-size:15px;">{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d F Y') }}</p>
        </div>
    </div>

    <div class="card-title">🧴 Detail Produk</div>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan->detail as $d)
            <tr>
                <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                <td>Rp {{ number_format($d->produk->harga ?? 0, 0, ',', '.') }}</td>
                <td>{{ $d->jumlah_produk }}</td>
                <td>Rp {{ number_format($d->sub_total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align:right;margin-top:16px;padding-top:12px;border-top:2px solid var(--nude);">
        <span style="font-size:14px;color:var(--brown);font-weight:600;">TOTAL HARGA: </span>
        <span style="font-size:20px;font-weight:700;color:var(--dark);">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</span>
    </div>
</div>
@endsection