
@extends('layouts.admin')
@section('title','Kelola Produk')
@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2 style="font-size:18px;color:var(--dark);">Daftar Produk</h2>
    <a href="/admin/produk/tambah" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $i => $p)
            <tr>
                <td>{{ $produk->firstItem() + $i }}</td>
                <td>
                    @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                        <img src="{{ asset('storage/' . $p->foto) }}"
                             style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--nude);">
                    @else
                        <span style="font-size:28px;">🧴</span>
                    @endif
                </td>
                <td style="font-weight:600;">{{ $p->nama_produk }}</td>
                <td>
                    @if($p->kategori)
                        <span class="badge badge-green">{{ $p->kategori->nama_kategori }}</span>
                    @else
                        <span style="color:#ccc;font-size:12px;">—</span>
                    @endif
                </td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>
                    <span class="badge {{ $p->stok > 0 ? 'badge-green' : 'badge-red' }}">
                        {{ $p->stok }} pcs
                    </span>
                </td>
                <td style="display:flex;gap:6px;align-items:center;">
                    <a href="/admin/produk/{{ $p->produk_id }}/edit" class="btn btn-rose btn-sm">Edit</a>
                    <form method="POST" action="/admin/produk/{{ $p->produk_id }}" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $produk->links() }}</div>
@endsection