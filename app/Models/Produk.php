<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $table      = 'produk';
    protected $primaryKey = 'produk_id';
    protected $fillable   = ['nama_produk', 'harga', 'stok', 'foto', 'kategori_id'];

    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'kategori_id');
    }

    public function detailPenjualan() {
        return $this->hasMany(DetailPenjualan::class, 'produk_id', 'produk_id');
    }

    // Helper: URL foto produk
    public function getFotoUrlAttribute(): string {
        if ($this->foto && file_exists(public_path('storage/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }
        return ''; // kosong = tampilkan emoji fallback di view
    }
}