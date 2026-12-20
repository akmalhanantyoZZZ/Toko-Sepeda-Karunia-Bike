<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('primaryImage')->latest();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%'.$search.'%');

                if (Schema::hasColumn('products', 'merek')) {
                    $q->orWhere('merek', 'like', '%'.$search.'%');
                }

                if (Schema::hasColumn('products', 'kategori')) {
                    $q->orWhere('kategori', 'like', '%'.$search.'%');
                }
            });
        }

        $kategoriFilter = trim((string) $request->query('kategori', ''));
        if ($kategoriFilter !== '' && Schema::hasColumn('products', 'kategori')) {
            $query->where('kategori', $kategoriFilter);
        }

        $products = $query->get();
        $allProducts = Product::select('id', 'kategori')->get();

        $sepedaCount = $allProducts->whereIn('kategori', array_keys(Product::KATEGORI_SEPEDA))->count();
        $aksesoriCount = $allProducts->whereNotIn('kategori', array_keys(Product::KATEGORI_SEPEDA))->count();

        return view('admin.produk.index', [
            'products' => $products,
            'sepedaCount' => $sepedaCount,
            'aksesoriCount' => $aksesoriCount,
            'search' => $search,
            'kategoriFilter' => $kategoriFilter,
        ]);
    }

    public function create(): View
    {
        $viewName = view()->exists('admin.produk.form')
            ? 'admin.produk.form'
            : 'admin.produk.create';

        return view($viewName, [
            'product' => null,
            'isEdit' => false,
            'kategoriSepeda' => array_keys(Product::KATEGORI_SEPEDA),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validasiProduk($request);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPaths) {
                $payload = $this->normalizeProductPayload($request, $validated);

                if (Schema::hasColumn('products', 'slug')) {
                    $payload['slug'] = $this->generateUniqueSlug($validated['nama_produk']);
                }

                $payload = $this->filterExistingColumns($payload);

                $product = new Product;
                $product->forceFill($payload);
                $product->save();

                $uploadedPaths = $this->storeUploadedImages($request, $product, true);
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            return back()
                ->withInput()
                ->withErrors(['db' => 'Gagal menyimpan produk ke database: '.$e->getMessage()]);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil disimpan.');
    }

    public function edit(Product $produk): View
    {
        $produk->load('images');

        $viewName = view()->exists('admin.produk.form')
            ? 'admin.produk.form'
            : 'admin.produk.create';

        return view($viewName, [
            'product' => $produk,
            'isEdit' => true,
            'kategoriSepeda' => array_keys(Product::KATEGORI_SEPEDA),
        ]);
    }

    public function update(Request $request, Product $produk): RedirectResponse
    {
        $validated = $this->validasiProduk($request, [
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
        ]);

        $uploadedPaths = [];
        $deletedPaths = [];

        try {
            DB::transaction(function () use ($request, $produk, $validated, &$uploadedPaths, &$deletedPaths) {
                $payload = $this->filterExistingColumns(
                    $this->normalizeProductPayload($request, $validated)
                );
                $produk->forceFill($payload);
                $produk->save();

                if ($request->filled('delete_images')) {
                    $imagesToDelete = ProductImage::where('product_id', $produk->id)
                        ->whereIn('id', $request->input('delete_images', []))
                        ->get();

                    foreach ($imagesToDelete as $img) {
                        if (! empty($img->image_path)) {
                            $deletedPaths[] = $img->image_path;
                        }
                        $img->delete();
                    }
                }

                $hasPrimary = $produk->images()->where('is_primary', true)->exists();
                $uploadedPaths = $this->storeUploadedImages($request, $produk, ! $hasPrimary);

                $firstImage = $produk->images()
                    ->orderByDesc('is_primary')
                    ->orderBy('id')
                    ->first();

                $this->setProductPrimaryImage($produk, $firstImage?->image_path);
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            return back()
                ->withInput()
                ->withErrors(['db' => 'Gagal memperbarui produk di database: '.$e->getMessage()]);
        }

        foreach ($deletedPaths as $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function toggleStatus(Product $produk): JsonResponse|RedirectResponse
    {
        $produk->forceFill([
            'is_active' => ! $produk->is_active,
        ])->save();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool) $produk->is_active,
            ]);
        }

        return back()->with('success', 'Status produk berhasil diperbarui.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        // Menghapus produk ikut menghapus isi pesanan dan data sewanya, jadi ditolak kalau sudah pernah dipakai.
        if ($produk->orderItems()->exists() || $produk->rentals()->exists()) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', "{$produk->nama_produk} tidak bisa dihapus karena sudah pernah dipesan atau disewa. Matikan Status Aktif supaya tidak tampil di katalog.");
        }

        $produk->load('images');
        $pathsToDelete = [];

        foreach ($produk->images as $img) {
            if (! empty($img->image_path)) {
                $pathsToDelete[] = $img->image_path;
            }
        }

        if (! empty($produk->gambar)) {
            $pathsToDelete[] = $produk->gambar;
        }

        DB::transaction(function () use ($produk) {
            $produk->images()->delete();
            $produk->delete();
        });

        foreach (array_unique($pathsToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * @param  array<string, list<mixed>>  $aturanTambahan
     * @return array<string, mixed>
     */
    private function validasiProduk(Request $request, array $aturanTambahan = []): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::in(array_keys(Product::KATEGORI_SEPEDA + Product::KATEGORI_AKSESORI))],
            'merek' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat_gram' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'spesifikasi' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'is_sewa' => ['nullable', 'boolean'],
            'harga_sewa_per_hari' => ['nullable', 'integer', 'min:0'],
            'stok_sewa' => ['nullable', 'integer', 'min:0'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ...$aturanTambahan,
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat tanpa titik atau koma.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'max' => ':attribute paling banyak :max karakter.',
            'in' => ':attribute yang dipilih tidak tersedia.',
            'boolean' => ':attribute tidak dikenal.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'images.*.max' => ':attribute paling besar 2 MB.',
            'uploaded' => ':attribute gagal diunggah. Pastikan ukurannya paling besar 2 MB.',
        ], [
            'nama_produk' => 'Nama produk',
            'kategori' => 'Kategori',
            'merek' => 'Merek',
            'harga' => 'Harga jual',
            'stok' => 'Stok jual',
            'berat_gram' => 'Berat',
            'deskripsi' => 'Deskripsi',
            'spesifikasi' => 'Spesifikasi',
            'is_active' => 'Status katalog',
            'harga_sewa_per_hari' => 'Harga sewa per hari',
            'stok_sewa' => 'Jumlah unit sewa',
            'images.*' => 'Foto produk',
        ]);
    }

    private function normalizeProductPayload(Request $request, array $validated): array
    {
        $isSepeda = isset(Product::KATEGORI_SEPEDA[$validated['kategori']]);
        $isSewa = $isSepeda ? $request->boolean('is_sewa') : false;

        return [
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'merek' => $validated['merek'] ?? null,
            'harga' => (int) $validated['harga'],
            'stok' => (int) $validated['stok'],
            'berat_gram' => (int) ($validated['berat_gram'] ?? 1000),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'spesifikasi' => $validated['spesifikasi'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_sewa' => $isSewa,
            'harga_sewa_per_hari' => $isSewa ? (int) ($validated['harga_sewa_per_hari'] ?? 0) : 0,
            'stok_sewa' => $isSewa ? (int) ($validated['stok_sewa'] ?? 0) : 0,
        ];
    }

    private function filterExistingColumns(array $payload): array
    {
        $filtered = [];
        foreach ($payload as $column => $value) {
            if (Schema::hasColumn('products', $column)) {
                $filtered[$column] = $value;
            }
        }

        return $filtered;
    }

    private function setProductPrimaryImage(Product $product, ?string $path): void
    {
        if (Schema::hasColumn('products', 'gambar')) {
            $product->forceFill(['gambar' => $path])->save();
        }
    }

    private function generateUniqueSlug(string $namaProduk): string
    {
        $base = Str::slug($namaProduk);
        $base = $base !== '' ? $base : 'produk';

        do {
            $slug = $base.'-'.Str::lower(Str::random(5));
        } while (Product::where('slug', $slug)->exists());

        return $slug;
    }

    /**
     * @return array<int, string>
     */
    private function storeUploadedImages(Request $request, Product $product, bool $allowFirstAsPrimary): array
    {
        if (! $request->hasFile('images')) {
            return [];
        }

        $files = array_values(array_filter(
            (array) $request->file('images'),
            fn ($file) => $file !== null && $file->isValid()
        ));

        $storedPaths = [];

        foreach ($files as $index => $file) {
            $path = $file->store('products', 'public');
            $storedPaths[] = $path;
            $isPrimary = $allowFirstAsPrimary && $index === 0;

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => $isPrimary,
            ]);

            if ($isPrimary) {
                $this->setProductPrimaryImage($product, $path);
            }
        }

        return $storedPaths;
    }
}
