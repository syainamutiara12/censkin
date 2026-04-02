<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;

class PenjualanController extends Controller {

    public function index() {
        $penjualan = Penjualan::with(['pelanggan', 'detail.produk'])
            ->latest()
            ->paginate(10);
        return view('admin.penjualan.index', compact('penjualan'));
    }

    public function show($id) {
        $penjualan = Penjualan::with(['pelanggan', 'detail.produk'])->findOrFail($id);
        return view('admin.penjualan.show', compact('penjualan'));
    }
}