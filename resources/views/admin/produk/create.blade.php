
@extends('layouts.admin')
@section('title','Tambah Produk')
@section('content')

<div style="max-width:560px;">
<div class="card">
    <div class="card-title">🧴 Tambah Produk Baru</div>
    <form method="POST" action="/admin/produk" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Vitamin C Serum" required>
            @error('nama_produk')<small style="color:red">{{ $message }}</small>@enderror
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id">
                <option value="">-- Tanpa Kategori --</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->kategori_id }}" {{ old('kategori_id') == $k->kategori_id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @if($kategori->isEmpty())
                <small style="color:var(--rose)">⚠ Belum ada kategori. <a href="/admin/kategori">Buat kategori dulu</a></small>
            @endif
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="85000" min="0" required>
                @error('harga')<small style="color:red">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                @error('stok')<small style="color:red">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Foto Produk <small style="color:#aaa">(jpg/png/webp, maks 2MB)</small></label>
            <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png,image/webp">
            @error('foto')<small style="color:red">{{ $message }}</small>@enderror
        </div>
        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="/admin/produk" class="btn" style="background:#ddd;color:#555;">Batal</a>
        </div>
    </form>
</div>
</div>
@endsection