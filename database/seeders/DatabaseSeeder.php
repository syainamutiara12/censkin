<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // ── Admin ──────────────────────────────────
        User::create([
            'name'     => 'Admin CENSKIN',
            'email'    => 'admin@censkin.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // ── Pembeli ────────────────────────────────
        $buyer = User::create([
            'name'     => 'Demo Pembeli',
            'email'    => 'buyer@censkin.com',
            'password' => Hash::make('buyer123'),
            'role'     => 'pembeli',
        ]);

        Pelanggan::create([
            'user_id'         => $buyer->id,
            'nama_pelanggan'  => 'Demo Pembeli',
            'alamat'          => 'Jl. Contoh No. 1, Samarinda',
            'nomor_telepon'   => '08123456789',
        ]);

        // ── Produk Skincare ────────────────────────
        $produk = [
            ['nama_produk' => 'Gentle Foam Cleanser',    'harga' => 85000,  'stok' => 50],
            ['nama_produk' => 'Hydrating Toner',          'harga' => 120000, 'stok' => 30],
            ['nama_produk' => 'Vitamin C Serum 15%',      'harga' => 210000, 'stok' => 25],
            ['nama_produk' => 'Daily Moisturizer SPF30',  'harga' => 175000, 'stok' => 40],
            ['nama_produk' => 'Niacinamide Essence 10%',  'harga' => 145000, 'stok' => 35],
            ['nama_produk' => 'Clay Mask Detox',          'harga' => 95000,  'stok' => 20],
        ];

        foreach ($produk as $p) {
            Produk::create($p);
        }
    }
}