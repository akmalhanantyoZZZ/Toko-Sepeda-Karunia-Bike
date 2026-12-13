<?php

namespace App\Http\Controllers;

use App\Models\Product;

class KatalogController extends Controller
{
    private array $kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];

    public function beranda()
    {
        $featuredBikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', $this->kategoriSepeda)
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('featuredBikes'));
    }

    public function beliSepeda()
    {
        $bikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', $this->kategoriSepeda)
            ->latest()
            ->get();

        $brands = $bikes->pluck('merek')->filter()->unique()->values();

        return view('beli-sepeda', compact('bikes', 'brands'));
    }

    public function detailProduk(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('images');

        return view('detail-produk', compact('product'));
    }
}