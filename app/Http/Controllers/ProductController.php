<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $products = Product::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%");
        })->paginate(5);

        return view('products.index', compact('products', 'search'));
    }

    public function create()
    {
        if (Auth::user()->role != 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
        
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_satuan' => 'required|numeric',
            'deskripsi_produk' => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('foto_produk')){
            $imageName = time().'.'.$request->foto_produk->extension();
            $request->foto_produk->move(public_path('images'), $imageName);
            $data['foto_produk'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk Berhasil Ditambahkan');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        if (Auth::user()->role != 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_satuan' => 'required|numeric',
            'deskripsi_produk' => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('foto_produk')){
            if ($product->foto_produk && file_exists(public_path('images/'.$product->foto_produk))) {
                unlink(public_path('images/'.$product->foto_produk));
            }

            $imageName = time().'.'.$request->foto_produk->extension();
            $request->foto_produk->move(public_path('images'), $imageName);
            $data['foto_produk'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk Berhasil Diperbarui');
    }

    public function destroy(Product $product)
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }

        if ($product->foto_produk && file_exists(public_path('images/'.$product->foto_produk))) {
            unlink(public_path('images/'.$product->foto_produk));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk Berhasil Dihapus');
    }
}