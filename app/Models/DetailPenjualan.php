<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model {
    protected $table      = 'detailpenjualan';
    protected $primaryKey = 'detail_id';
    protected $fillable   = ['penjualan_id', 'produk_id', 'jumlah_produk', 'sub_total'];

    public function produk() {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    public function penjualan() {
        return $this->belongsTo(Penjualan::class, 'penjualan_id', 'penjualan_id');
    }
}