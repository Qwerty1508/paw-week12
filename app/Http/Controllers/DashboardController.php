<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalAset = Product::sum('harga_satuan');

        return view('dashboard', compact('totalProduk', 'totalAset'));
    }
}