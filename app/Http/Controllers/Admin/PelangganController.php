<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;

class PelangganController extends Controller {

    public function index() {
        $pelanggan = Pelanggan::with('user')->latest()->paginate(10);
        return view('admin.pelanggan.index', compact('pelanggan'));
    }
}