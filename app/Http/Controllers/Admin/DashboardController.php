<?php

namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\User;
 
class DashboardController extends Controller {
    public function index() {
        $data = [
            'total_produk'    => Produk::count(),
            'total_pelanggan' => Pelanggan::count(),
            'total_penjualan' => Penjualan::count(),
            'total_revenue'   => Penjualan::sum('total_harga'),
            'penjualan_baru'  => Penjualan::with('pelanggan')->latest()->take(5)->get(),
        ];
        return view('admin.dashboard', $data);
    }
}