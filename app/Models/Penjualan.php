<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model {
    protected $table      = 'penjualan';
    protected $primaryKey = 'penjualan_id';
    protected $fillable   = ['tanggal_penjualan', 'total_harga', 'pelanggan_id'];

    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id');
    }

    public function detail() {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id', 'penjualan_id');
    }
}