<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller {

    // Tampilkan form checkout
    public function create(Request $request) {
        $produk_id = $request->produk_id;
        $qty       = $request->qty ?? 1;
        $produk    = Produk::findOrFail($produk_id);
        return view('pembeli.checkout', compact('produk', 'qty'));
    }

    // Proses checkout / buat penjualan baru
    public function store(Request $request) {
        $request->validate([
            'produk_id' => 'required|exists:produk,produk_id',
            'qty'       => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $pelanggan = Pelanggan::where('user_id', auth()->id())->first();

        if (!$pelanggan) {
            return back()->with('error', 'Data pelanggan tidak ditemukan.');
        }

        DB::transaction(function () use ($request, $produk, $pelanggan) {
            $sub_total = $produk->harga * $request->qty;

            $penjualan = Penjualan::create([
                'pelanggan_id'      => $pelanggan->pelanggan_id,
                'tanggal_penjualan' => now()->toDateString(),
                'total_harga'       => $sub_total,
            ]);

            DetailPenjualan::create([
                'penjualan_id'  => $penjualan->penjualan_id,
                'produk_id'     => $produk->produk_id,
                'jumlah_produk' => $request->qty,
                'sub_total'     => $sub_total,
            ]);

            // Kurangi stok
            $produk->decrement('stok', $request->qty);
        });

        return redirect('/pembeli/riwayat')->with('success', 'Pembelian berhasil! Terima kasih.');
    }

    // Riwayat penjualan milik pembeli ini
    public function riwayat() {
        $pelanggan = Pelanggan::where('user_id', auth()->id())->first();
        $penjualan = $pelanggan
            ? Penjualan::with('detail.produk')
                ->where('pelanggan_id', $pelanggan->pelanggan_id)
                ->latest()->get()
            : collect();

        return view('pembeli.riwayat', compact('penjualan'));
    }
}