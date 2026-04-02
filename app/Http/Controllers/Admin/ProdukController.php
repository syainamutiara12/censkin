<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller {

    public function index() {
        $produk   = Produk::with('kategori')->latest()->paginate(10);
        return view('admin.produk.index', compact('produk'));
    }

    public function create() {
        $kategori = Kategori::all();
        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_produk'  => 'required|string|max:255',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'kategori_id'  => 'nullable|exists:kategori,kategori_id',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'harga', 'stok', 'kategori_id']);

        if ($request->hasFile('foto')) {
            // Simpan ke storage/app/public/produk → public/storage/produk
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        Produk::create($data);
        return redirect('/admin/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id) {
        $produk   = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nama_produk'  => 'required|string|max:255',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'kategori_id'  => 'nullable|exists:kategori,kategori_id',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data   = $request->only(['nama_produk', 'harga', 'stok', 'kategori_id']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau ada
            if ($produk->foto && \Storage::disk('public')->exists($produk->foto)) {
                \Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);
        return redirect('/admin/produk')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id) {
        $produk = Produk::findOrFail($id);
        if ($produk->foto && \Storage::disk('public')->exists($produk->foto)) {
            \Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();
        return redirect('/admin/produk')->with('success', 'Produk berhasil dihapus!');
    }
}