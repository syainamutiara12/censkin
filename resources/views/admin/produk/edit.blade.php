
@extends('layouts.admin')
@section('title','Edit Produk')
@section('content')

<div style="max-width:560px;">
<div class="card">
    <div class="card-title">✏️ Edit Produk</div>
    <form method="POST" action="/admin/produk/{{ $produk->produk_id }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            @error('nama_produk')<small style="color:red">{{ $message }}</small>@enderror
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id">
                <option value="">-- Tanpa Kategori --</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->kategori_id }}"
                        {{ old('kategori_id', $produk->kategori_id) == $k->kategori_id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" required>
                @error('harga')<small style="color:red">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required>
                @error('stok')<small style="color:red">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Foto Produk <small style="color:#aaa">(kosongkan jika tidak diganti)</small></label>
            @if($produk->foto)
                <div style="margin-bottom:8px;">
                    <img src="{{ asset('storage/' . $produk->foto) }}"
                         style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--nude);"
                         onerror="this.style.display='none'">
                    <small style="display:block;color:#aaa;margin-top:4px;">Foto saat ini</small>
                </div>
            @endif
            <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png,image/webp">
            @error('foto')<small style="color:red">{{ $message }}</small>@enderror
        </div>
        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">Update Produk</button>
            <a href="/admin/produk" class="btn" style="background:#ddd;color:#555;">Batal</a>
        </div>
    </form>
</div>
</div>
@endsection