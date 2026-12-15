<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        $rentalBikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->where('is_sewa', true)
            ->latest()
            ->get();

        $requestedId = (int) $request->query('product_id', 0);
        $selectedBike = $rentalBikes->firstWhere('id', $requestedId)
            ?? $rentalBikes->firstWhere('stok_sewa', '>', 0)
            ?? $rentalBikes->first();

        return view('sewa-sepeda', compact('rentalBikes', 'selectedBike'));
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk menyewa sepeda.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'nama_lengkap' => ['required', 'string', 'max:255', Rule::in([Auth::user()->name])],
            'no_wa' => ['required', 'string', 'max:20'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'durasi_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'metode_pembayaran' => ['required', 'in:QRIS,Transfer Bank BCA,Bayar di Toko'],
        ], [
            'product_id.required' => 'Silakan pilih unit sepeda yang ingin disewa.',
            'nama_lengkap.in' => 'Nama pemesan harus sesuai dengan nama akun Anda.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi sewa.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
        ]);

        try {
            $rental = DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $product->is_active || ! $product->is_sewa || $product->stok_sewa < 1) {
                    throw new \RuntimeException("Maaf, unit {$product->nama_produk} sedang tidak tersedia untuk disewa.");
                }

                do {
                    $kodeSewa = 'SW-'.strtoupper(Str::random(5));
                } while (Rental::where('kode_sewa', $kodeSewa)->exists());

                $durasi = (int) $validated['durasi_hari'];
                $totalHarga = $product->harga_sewa_per_hari * $durasi;

                $rental = Rental::create([
                    'kode_sewa' => $kodeSewa,
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'no_wa' => $validated['no_wa'],
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'durasi_hari' => $durasi,
                    'total_harga' => $totalHarga,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'status_pembayaran' => 'menunggu',
                    'status_sewa' => 'menunggu_bayar',
                ]);

                $product->decrement('stok_sewa', 1);

                $user = Auth::user();
                if ($user && empty($user->no_wa)) {
                    $user->update(['no_wa' => $validated['no_wa']]);
                }

                return $rental;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('sewa.berhasil', $rental->kode_sewa);
    }

    public function berhasil(string $kodeSewa)
    {
        $rental = Rental::with(['product', 'user'])
            ->where('kode_sewa', $kodeSewa)
            ->firstOrFail();

        if (Auth::check() && Auth::id() !== $rental->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('sewa-berhasil', compact('rental'));
    }
}
