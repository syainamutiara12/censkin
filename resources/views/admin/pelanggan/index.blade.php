
@extends('layouts.admin')
@section('title','Data Pelanggan')
@section('content')

<div class="card" style="padding:0;overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid var(--nude);background:#fff;">
        <strong>👤 Daftar Pelanggan Terdaftar</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pelanggan as $i => $p)
            <tr>
                <td>{{ $pelanggan->firstItem() + $i }}</td>
                <td>{{ $p->nama_pelanggan }}</td>
                <td>{{ $p->user->email ?? '-' }}</td>
                <td>{{ $p->nomor_telepon ?? '-' }}</td>
                <td>{{ $p->alamat ?? '-' }}</td>
                <td>{{ $p->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#aaa;padding:24px;">Belum ada pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $pelanggan->links() }}</div>
@endsection