<?php

namespace App\Http\Controllers;

use App\Models\Product;

class KatalogController extends Controller
{
    public function beranda()
    {
        $featuredBikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', array_keys(Product::KATEGORI_SEPEDA))
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('featuredBikes'));
    }

    public function beliSepeda()
    {
        $bikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', array_keys(Product::KATEGORI_SEPEDA))
            ->latest()
            ->get();

        $brands = $bikes->pluck('merek')->filter()->unique()->values();

        return view('Pelanggan.beli-sepeda', compact('bikes', 'brands'));
    }

    public function beliAksesori()
    {
        $accessories = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', array_keys(Product::KATEGORI_AKSESORI))
            ->latest()
            ->get();

        $brands = $accessories->pluck('merek')->filter()->unique()->values();

        return view('Pelanggan.beli-aksesori', compact('accessories', 'brands'));
    }

    public function detailProduk(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('images');

        $isAksesori = isset(Product::KATEGORI_AKSESORI[$product->kategori]);
        $relatedCategories = array_keys($isAksesori ? Product::KATEGORI_AKSESORI : Product::KATEGORI_SEPEDA);

        $relatedProducts = Product::with('primaryImage')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->whereIn('kategori', $relatedCategories)
            ->latest()
            ->take(3)
            ->get();

        return view('Pelanggan.detail-produk', compact('product', 'relatedProducts', 'isAksesori'));
    }
}
