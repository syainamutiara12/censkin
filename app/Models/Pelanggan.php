<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model {
    protected $table      = 'pelanggan';
    protected $primaryKey = 'pelanggan_id';
    protected $fillable   = ['user_id', 'nama_pelanggan', 'alamat', 'nomor_telepon'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function penjualan() {
        return $this->hasMany(Penjualan::class, 'pelanggan_id', 'pelanggan_id');
    }
}