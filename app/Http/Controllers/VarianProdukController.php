<?php

namespace App\Http\Controllers;

use App\Models\VarianProduk;

class VarianProdukController extends Controller
{
    public function index()
    {
        $varian = VarianProduk::with('produk')->latest()->get();

        return view('varian-produk.index', compact('varian'));
    }
}