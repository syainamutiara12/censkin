<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller {

    public function index() {
        $kategori = Kategori::withCount('produk')->latest()->get();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ]);
        Kategori::create($request->only(['nama_kategori', 'deskripsi']));
        return back()->with('success', 'Kategori "' . $request->nama_kategori . '" berhasil ditambahkan!');
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,' . $id . ',kategori_id',
            'deskripsi'     => 'nullable|string',
        ]);
        Kategori::findOrFail($id)->update($request->only(['nama_kategori', 'deskripsi']));
        return back()->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy($id) {
        Kategori::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}