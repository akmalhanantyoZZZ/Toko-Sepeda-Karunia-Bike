<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KeranjangController extends Controller
{
    private array $tarifOngkir = [
        'ambil_toko' => 0,
        'kurir_toko' => 15000,
        'jne' => 28000,
        'jnt' => 26000,
    ];

    public function index()
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = empty($productIds)
            ? collect()
            : Product::with('primaryImage')->whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $totalBeratGram = 0;

        foreach ($cart as $id => $item) {
            $produkDb = $products->get($id);
            $harga = $produkDb ? $produkDb->harga : $item['harga'];
            $berat = $produkDb ? $produkDb->berat_gram : ($item['berat_gram'] ?? 1000);
            $qty = $item['qty'];

            $subtotal += ($harga * $qty);
            $totalBeratGram += ($berat * $qty);
        }

        return view('Pelanggan.keranjang', compact('cart', 'products', 'subtotal', 'totalBeratGram'));
    }

    public function tambah(Request $request, Product $product)
    {
        if (! $product->is_active) {
            abort(404);
        }

        if ($product->stok < 1) {
            return back()->with('error', 'Stok untuk '.$product->nama_produk.' sedang habis.');
        }

        $inputQty = (int) $request->input('qty', 1);
        $qty = max(1, min($inputQty, $product->stok));
        $cart = session('cart', []);
        $productId = $product->id;
        $beliSekarang = $request->input('aksi') === 'beli';
        $existingQty = $cart[$productId]['qty'] ?? 0;

        if (! $beliSekarang && $existingQty >= $product->stok) {
            return back()->with('error', 'Semua stok '.$product->nama_produk.' sudah ada di keranjangmu.');
        }

        if (isset($cart[$productId])) {
            $newQty = $beliSekarang ? $qty : $existingQty + $qty;
            $cart[$productId]['qty'] = min($newQty, $product->stok);
        } else {
            $imgPath = $product->primaryImage?->image_path ?? $product->gambar;
            $cart[$productId] = [
                'product_id' => $productId,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'berat_gram' => $product->berat_gram,
                'gambar' => $imgPath,
                'qty' => $qty,
            ];
        }

        session(['cart' => $cart]);

        if ($beliSekarang) {
            return redirect()->route('checkout.index');
        }

        $qtyDitambahkan = $cart[$productId]['qty'] - $existingQty;

        return back()->with('success', $qtyDitambahkan.'x '.$product->nama_produk.' ditambahkan ke keranjang');
    }

    public function updateQty(Request $request, int $productId)
    {
        $cart = session('cart', []);

        if (! isset($cart[$productId])) {
            return back();
        }

        $product = Product::find($productId);
        $maxStok = $product ? max(1, $product->stok) : 99;
        $qty = (int) $request->input('qty', 1);

        if ($qty <= 0) {
            return $this->hapus($productId);
        }

        $cart[$productId]['qty'] = min($qty, $maxStok);

        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah barang di keranjang diperbarui.');
    }

    public function hapus(int $productId)
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function showCheckout()
    {
        if (! Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk terlebih dahulu untuk melanjutkan ke halaman checkout.');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanjamu masih kosong.');
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)
            ->get()
            ->keyBy('id');
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $produkDb = $products->get($id);
            $harga = $produkDb ? $produkDb->harga : $item['harga'];
            $qty = $item['qty'];
            $subtotal += ($harga * $qty);
        }

        return view('Pelanggan.checkout', compact('cart', 'products', 'subtotal'));
    }

    public function checkout(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk menyelesaikan pesanan.');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'no_wa' => ['required', 'string', 'max:20', 'regex:'.User::POLA_NO_WA],
            'delivery' => ['required', 'in:pickup,ship'],
            'courier' => ['required_if:delivery,ship', 'nullable', 'in:kurir_toko,jne,jnt'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'alamat_jalan' => ['required_if:delivery,ship', 'nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['required', 'string'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi pesanan.',
            'no_wa.regex' => 'Nomor WhatsApp belum benar. Contoh: 0812-3456-7890.',
            'alamat_jalan.required_if' => 'Alamat lengkap wajib diisi untuk pengiriman.',
        ]);

        $metodePengiriman = $validated['delivery'] === 'pickup'
            ? 'ambil_toko'
            : ($validated['courier'] ?? 'kurir_toko');

        $request->validate([
            'metode_pembayaran' => [Rule::in(Order::metodePembayaranUntuk($metodePengiriman))],
        ], [
            'metode_pembayaran.in' => 'Metode pembayaran ini tidak tersedia untuk pengiriman yang dipilih.',
        ]);

        $ongkir = $this->tarifOngkir[$metodePengiriman] ?? 0;

        try {
            $order = DB::transaction(
                function () use (
                    $cart,
                    $validated,
                    $metodePengiriman,
                    $ongkir
                ) {
                    $productIds = array_keys($cart);
                    $products = Product::whereIn('id', $productIds)
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    $subtotal = 0;
                    $itemsToInsert = [];

                    foreach ($cart as $productId => $item) {
                        $product = $products->get($productId);
                        $isAktif = $product ? (bool) $product->is_active : false;
                        $stokTersedia = $isAktif ? (int) $product->stok : 0;
                        $qtyBeli = (int) $item['qty'];

                        if (! $product || $stokTersedia < $qtyBeli) {
                            $nama = $product ? $product->nama_produk : $item['nama_produk'];
                            throw new \RuntimeException("Stok untuk {$nama} tidak mencukupi. Silakan sesuaikan jumlah di keranjang.");
                        }

                        $hargaSatuan = $product->harga;
                        $subtotal += ($hargaSatuan * $qtyBeli);
                        $itemsToInsert[] = [
                            'product' => $product,
                            'qty' => $qtyBeli,
                            'harga_satuan' => $hargaSatuan,
                        ];
                    }

                    do {
                        $kodeOrder = 'BL-'.strtoupper(Str::random(5));
                    } while (Order::where('kode_order', $kodeOrder)->exists());

                    if ($metodePengiriman === 'ambil_toko') {
                        $alamatFinal = 'Ambil di Toko ('.StoreSetting::aktif()->alamat_lengkap.')';
                    } else {
                        $jalan = trim((string) ($validated['alamat_jalan'] ?? ''));
                        $kecamatan = trim((string) ($validated['kecamatan'] ?? ''));
                        $kota = trim((string) ($validated['kota'] ?? ''));
                        $bagianAlamat = array_filter([$jalan, $kecamatan, $kota]);
                        $alamatFinal = implode(', ', $bagianAlamat);
                    }

                    $totalBayar = $subtotal + $ongkir;

                    $order = Order::create([
                        'kode_order' => $kodeOrder,
                        'user_id' => Auth::id(),
                        'no_wa' => $validated['no_wa'],
                        'metode_pengiriman' => $metodePengiriman,
                        'alamat_pengiriman' => $alamatFinal,
                        'catatan' => $validated['catatan'] ?? null,
                        'ongkir' => $ongkir,
                        'total_harga' => $totalBayar,
                        'metode_pembayaran' => $validated['metode_pembayaran'],
                        'status_pembayaran' => 'menunggu',
                        'status_pesanan' => 'menunggu_konfirmasi',
                    ]);

                    foreach ($itemsToInsert as $row) {
                        $produkItem = $row['product'];
                        $qtyItem = $row['qty'];

                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $produkItem->id,
                            'qty' => $qtyItem,
                            'harga_satuan' => $row['harga_satuan'],
                        ]);

                        $produkItem->decrement('stok', $qtyItem);
                    }

                    /** @var User|null $user */
                    $user = Auth::user();
                    if ($user) {
                        $dataUser = [];
                        if (empty($user->no_wa)) {
                            $dataUser['no_wa'] = $validated['no_wa'];
                        }
                        if (empty($user->alamat) && $metodePengiriman !== 'ambil_toko') {
                            // Kota dan kecamatan punya kolom sendiri di checkout, jadi yang diingat cukup alamat jalannya.
                            $dataUser['alamat'] = $jalan;
                        }
                        if (! empty($dataUser)) {
                            $user->update($dataUser);
                        }
                    }

                    return $order;
                }
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }

        session()->forget('cart');

        return redirect()->route($order->bisaDibayarOnline() ? 'pembayaran.show' : 'checkout.berhasil', $order->kode_order);
    }

    public function berhasil(string $kodeOrder)
    {
        $order = Order::with('items.product')
            ->where('kode_order', $kodeOrder)
            ->firstOrFail();

        if (Auth::check() && Auth::id() !== $order->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('Pelanggan.pembayaran-berhasil', compact('order'));
    }
}
