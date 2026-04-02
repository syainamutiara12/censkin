
@extends('layouts.admin')
@section('title','Kelola Kategori')
@section('content')

<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:24px;align-items:start;">

    {{-- FORM TAMBAH --}}
    <div class="card">
        <div class="card-title">➕ Tambah Kategori Baru</div>
        <form method="POST" action="/admin/kategori">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" placeholder="Contoh: Facial Wash, Toner, Serum..." value="{{ old('nama_kategori') }}" required>
                @error('nama_kategori')<small style="color:red">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label>Deskripsi <span style="color:#aaa;font-weight:400">(opsional)</span></label>
                <textarea name="deskripsi" rows="3" style="width:100%;padding:10px 14px;border:1px solid var(--nude);border-radius:8px;font-size:14px;resize:vertical;" placeholder="Deskripsi singkat kategori...">{{ old('deskripsi') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </form>
    </div>

    {{-- DAFTAR KATEGORI --}}
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--nude);font-weight:700;font-size:14px;color:var(--brown);">
            🏷️ Daftar Kategori ({{ $kategori->count() }})
        </div>
        @if($kategori->isEmpty())
            <p style="text-align:center;color:#aaa;padding:30px;font-size:14px;">Belum ada kategori. Tambahkan di sebelah kiri!</p>
        @else
            @foreach($kategori as $kat)
            <div style="padding:14px 20px;border-bottom:1px solid var(--cream);" id="kat-{{ $kat->kategori_id }}">
                {{-- Tampilan normal --}}
                <div class="kat-display-{{ $kat->kategori_id }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <div style="font-size:15px;font-weight:600;color:var(--dark);">{{ $kat->nama_kategori }}</div>
                            @if($kat->deskripsi)
                                <div style="font-size:12px;color:#aaa;margin-top:2px;">{{ $kat->deskripsi }}</div>
                            @endif
                            <div style="font-size:12px;color:var(--rose);margin-top:4px;">{{ $kat->produk_count }} produk</div>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <button onclick="toggleEdit({{ $kat->kategori_id }})" class="btn btn-rose btn-sm">Edit</button>
                            <form method="POST" action="/admin/kategori/{{ $kat->kategori_id }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Form edit (tersembunyi) --}}
                <div class="kat-edit-{{ $kat->kategori_id }}" style="display:none;">
                    <form method="POST" action="/admin/kategori/{{ $kat->kategori_id }}">
                        @csrf @method('PUT')
                        <div class="form-group" style="margin-bottom:10px;">
                            <label style="font-size:12px;color:var(--brown);font-weight:600;">Nama Kategori</label>
                            <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" required
                                   style="padding:8px 12px;border:1.5px solid var(--rose);border-radius:7px;font-size:14px;width:100%;">
                        </div>
                        <div class="form-group" style="margin-bottom:10px;">
                            <label style="font-size:12px;color:var(--brown);font-weight:600;">Deskripsi</label>
                            <textarea name="deskripsi" rows="2"
                                      style="width:100%;padding:8px 12px;border:1.5px solid var(--rose);border-radius:7px;font-size:14px;resize:vertical;">{{ $kat->deskripsi }}</textarea>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            <button type="button" onclick="toggleEdit({{ $kat->kategori_id }})" class="btn btn-sm" style="background:#ddd;color:#555;">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>

<script>
function toggleEdit(id) {
    const display = document.querySelector('.kat-display-' + id);
    const edit    = document.querySelector('.kat-edit-' + id);
    const isHidden = edit.style.display === 'none';
    display.style.display = isHidden ? 'none' : 'block';
    edit.style.display    = isHidden ? 'block' : 'none';
}
</script>
@endsection