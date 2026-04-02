<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller {

    // Tampilkan keranjang
    public function index() {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        $total = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);
        return view('pembeli.keranjang', compact('keranjang', 'total'));
    }

    // Tambah ke keranjang
    public function tambah(Request $request) {
        $request->validate([
            'produk_id' => 'required|exists:produk,produk_id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // Kalau produk sudah ada di keranjang, tambah jumlahnya
        $existing = Keranjang::where('user_id', auth()->id())
            ->where('produk_id', $request->produk_id)
            ->first();

        if ($existing) {
            $newJumlah = $existing->jumlah + $request->jumlah;
            if ($produk->stok < $newJumlah) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah tersebut!');
            }
            $existing->update(['jumlah' => $newJumlah]);
        } else {
            Keranjang::create([
                'user_id'   => auth()->id(),
                'produk_id' => $request->produk_id,
                'jumlah'    => $request->jumlah,
            ]);
        }

        return back()->with('success', '"' . $produk->nama_produk . '" ditambahkan ke keranjang!');
    }

    // Update jumlah di keranjang
    public function update(Request $request, $id) {
        $item   = Keranjang::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $jumlah = max(1, (int) $request->jumlah);

        if ($item->produk->stok < $jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }
        $item->update(['jumlah' => $jumlah]);
        return back()->with('success', 'Jumlah diperbarui.');
    }

    // Hapus dari keranjang
    public function hapus($id) {
        Keranjang::where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // Checkout semua item di keranjang
    public function checkout() {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect('/pembeli/keranjang')->with('error', 'Keranjang masih kosong!');
        }

        $pelanggan = Pelanggan::where('user_id', auth()->id())->first();
        if (!$pelanggan) {
            return redirect('/pembeli/keranjang')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        // Cek stok semua item dulu
        foreach ($keranjang as $item) {
            if ($item->produk->stok < $item->jumlah) {
                return redirect('/pembeli/keranjang')
                    ->with('error', 'Stok "' . $item->produk->nama_produk . '" tidak mencukupi!');
            }
        }

        DB::transaction(function () use ($keranjang, $pelanggan) {
            $total = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);

            $penjualan = Penjualan::create([
                'pelanggan_id'      => $pelanggan->pelanggan_id,
                'tanggal_penjualan' => now()->toDateString(),
                'total_harga'       => $total,
            ]);

            foreach ($keranjang as $item) {
                DetailPenjualan::create([
                    'penjualan_id'  => $penjualan->penjualan_id,
                    'produk_id'     => $item->produk_id,
                    'jumlah_produk' => $item->jumlah,
                    'sub_total'     => $item->produk->harga * $item->jumlah,
                ]);
                $item->produk->decrement('stok', $item->jumlah);
            }

            // Kosongkan keranjang
            Keranjang::where('user_id', auth()->id())->delete();
        });

        return redirect('/pembeli/riwayat')->with('success', 'Pembelian dari keranjang berhasil! Terima kasih.');
    }
}