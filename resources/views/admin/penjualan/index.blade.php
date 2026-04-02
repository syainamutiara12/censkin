
@extends('layouts.admin')
@section('title','Data Penjualan')
@section('content')

<div class="card" style="padding:0;overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid var(--nude);background:#fff;">
        <strong>📋 Semua Transaksi Penjualan</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>#ID</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualan as $p)
            <tr>
                <td>#{{ $p->penjualan_id }}</td>
                <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_penjualan)->format('d M Y') }}</td>
                <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                <td><a href="/admin/penjualan/{{ $p->penjualan_id }}" class="btn btn-rose btn-sm">Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">Belum ada data penjualan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $penjualan->links() }}</div>
@endsection