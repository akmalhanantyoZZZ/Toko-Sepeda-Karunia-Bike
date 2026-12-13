<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private array $kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];

    public function index()
    {
        $products = Product::with('primaryImage')->latest()->get();
        $sepedaCount = $products->whereIn('kategori', $this->kategoriSepeda)->count();
        $aksesoriCount = $products->whereNotIn('kategori', $this->kategoriSepeda)->count();

        return view('admin.produk.index', compact('products', 'sepedaCount', 'aksesoriCount'));
    }

    public function create()
    {
        return view('admin.produk.form', ['product' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|in:mtb,road_bike,folding_bike,sepeda_tidak_utuh,sparepart,aksesoris,helm,lampu',
            'merek' => 'nullable|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'spesifikasi' => 'nullable|string',
            'is_active' => 'required|boolean',
            'is_sewa' => 'nullable|boolean',
            'harga_sewa_per_hari' => 'nullable|integer|min:0',
            'stok_sewa' => 'nullable|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $isSepeda = in_array($validated['kategori'], $this->kategoriSepeda);
        $validated['berat_gram'] = $validated['berat_gram'] ?? 1000;
        $validated['is_sewa'] = $isSepeda ? (bool) ($request->is_sewa ?? false) : false;
        $validated['harga_sewa_per_hari'] = $validated['is_sewa'] ? ($validated['harga_sewa_per_hari'] ?? 0) : 0;
        $validated['stok_sewa'] = $validated['is_sewa'] ? ($validated['stok_sewa'] ?? 0) : 0;

        unset($validated['images']);
        $product = Product::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);

                if ($index === 0) {
                    $product->update(['gambar' => $path]);
                }
            }
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $produk)
    {
        $produk->load('images');
        return view('admin.produk.form', ['product' => $produk]);
    }

    public function update(Request $request, Product $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|in:mtb,road_bike,folding_bike,sepeda_tidak_utuh,sparepart,aksesoris,helm,lampu',
            'merek' => 'nullable|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'spesifikasi' => 'nullable|string',
            'is_active' => 'required|boolean',
            'is_sewa' => 'nullable|boolean',
            'harga_sewa_per_hari' => 'nullable|integer|min:0',
            'stok_sewa' => 'nullable|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images' => 'nullable|array',
        ]);

        $isSepeda = in_array($validated['kategori'], $this->kategoriSepeda);
        $validated['berat_gram'] = $validated['berat_gram'] ?? 1000;
        $validated['is_sewa'] = $isSepeda ? (bool) ($request->is_sewa ?? false) : false;
        $validated['harga_sewa_per_hari'] = $validated['is_sewa'] ? ($validated['harga_sewa_per_hari'] ?? 0) : 0;
        $validated['stok_sewa'] = $validated['is_sewa'] ? ($validated['stok_sewa'] ?? 0) : 0;

        unset($validated['images'], $validated['delete_images']);
        $produk->update($validated);

        if ($request->filled('delete_images')) {
            $imagesToDelete = ProductImage::where('product_id', $produk->id)
                ->whereIn('id', $request->delete_images)
                ->get();

            foreach ($imagesToDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
        }

        if ($request->hasFile('images')) {
            $hasPrimary = $produk->images()->where('is_primary', true)->exists();
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $produk->id,
                    'image_path' => $path,
                    'is_primary' => !$hasPrimary && $index === 0,
                ]);
            }
        }

        $firstImage = $produk->images()->orderByDesc('is_primary')->first();
        $produk->update(['gambar' => $firstImage?->image_path]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function toggleStatus(Product $produk)
    {
        $produk->update(['is_active' => !$produk->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $produk->is_active,
        ]);
    }

    public function destroy(Product $produk)
    {
        foreach ($produk->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}