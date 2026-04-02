<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Keranjang;
use Illuminate\Http\Request;

class HomeController extends Controller {

    public function index(Request $request) {
        $kategoriList = Kategori::withCount(['produk' => fn($q) => $q->where('stok', '>', 0)])->get();

        $query = Produk::with('kategori')->where('stok', '>', 0);

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Search
        if ($request->filled('cari')) {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        }

        $produk = $query->latest()->get();

        // Jumlah item di keranjang
        $jumlahKeranjang = Keranjang::where('user_id', auth()->id())->count();

        $kategoriAktif = $request->kategori;

        return view('pembeli.home', compact('produk', 'kategoriList', 'jumlahKeranjang', 'kategoriAktif'));
    }
}