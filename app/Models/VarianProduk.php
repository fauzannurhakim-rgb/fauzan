<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduk extends Model
{
    protected $table = 'varian_produk';
    protected $primaryKey = 'varian_id';

    protected $fillable = [
        'id_produk', 'jenis_varian', 'jenis_ukuran', 'harga', 'stok',
    ];
}