<?php

namespace App\Http\Controllers;

use App\Models\Product;

class KatalogController extends Controller
{
    private array $kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];

    private array $kategoriAksesori = ['aksesoris', 'helm', 'lampu', 'sparepart'];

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

        return view('Pelanggan.beli-sepeda', compact('bikes', 'brands'));
    }

    public function beliAksesori()
    {
        $accessories = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('kategori', $this->kategoriAksesori)
            ->latest()
            ->get();

        $brands = $accessories->pluck('merek')->filter()->unique()->values();

        return view('Pelanggan.beli-aksesori', compact('accessories', 'brands'));
    }

    public function detailProduk(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('images');

        $isAksesori = in_array($product->kategori, $this->kategoriAksesori, true);
        $relatedCategories = $isAksesori ? $this->kategoriAksesori : $this->kategoriSepeda;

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