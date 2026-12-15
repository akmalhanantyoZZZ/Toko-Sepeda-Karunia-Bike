<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SewaController extends Controller
{
    public function formSewa()
    {
        $rentalBikes = Product::with('primaryImage')
            ->where('is_active', true)
            ->where('is_sewa', true)
            ->latest()
            ->get();

        return view('sewa-sepeda', compact('rentalBikes'));
    }

    public function storeSewa(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk menyewa sepeda.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'no_wa' => ['required', 'string', 'max:20'],
            'tanggal_mulai' => ['required', 'date'],
            'durasi_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
        ], [
            'product_id.required' => 'Pilih unit sepeda yang ingin disewa.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
        ]);

        try {
            $rental = DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$product->is_active || !$product->is_sewa || $product->stok_sewa < 1) {
                    throw new \RuntimeException('Unit sepeda yang dipilih sedang tidak tersedia untuk disewa.');
                }

                $durasi = (int) $validated['durasi_hari'];
                $totalHarga = (int) $product->harga_sewa_per_hari * $durasi;

                do {
                    $kodeSewa = 'SW-' . strtoupper(Str::random(4));
                } while (Rental::where('kode_sewa', $kodeSewa)->exists());

                $rental = Rental::create([
                    'kode_sewa' => $kodeSewa,
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'no_wa' => $validated['no_wa'],
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'durasi_hari' => $durasi,
                    'total_harga' => $totalHarga,
                    'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'Transfer / Tunai',
                    'status_pembayaran' => 'menunggu',
                    'status_sewa' => 'menunggu_bayar',
                ]);

                $product->decrement('stok_sewa', 1);

                return $rental;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('sewa.berhasil', $rental->kode_sewa);
    }

    public function sewaBerhasil(string $kodeSewa)
    {
        $rental = Rental::with(['product', 'user'])
            ->where('kode_sewa', $kodeSewa)
            ->firstOrFail();

        $tanggalSelesai = Carbon::parse($rental->tanggal_mulai)->addDays($rental->durasi_hari);

        return view('pembayaran-berhasil', [
            'order' => (object) [
                'kode_order' => $rental->kode_sewa,
                'created_at' => $rental->created_at,
                'metode_pembayaran' => $rental->metode_pembayaran ?? 'Konfirmasi Admin',
                'total_harga' => $rental->total_harga,
                'items' => collect([
                    (object) [
                        'qty' => $rental->durasi_hari,
                        'product' => (object) [
                            'nama_produk' => ($rental->product?->nama_produk ?? 'Sepeda Sewa') . ' (Mulai ' . Carbon::parse($rental->tanggal_mulai)->format('d M Y') . ' s/d ' . $tanggalSelesai->format('d M Y') . ')',
                        ],
                    ],
                ]),
                'metode_pengiriman' => 'ambil_toko',
                'alamat_pengiriman' => 'Ambil di Toko (Jl. Jenderal Sudirman No. 412, Purwokerto Timur)',
            ],
        ]);
    }

    public function formServis()
    {
        return view('servis-sepeda');
    }

    public function storeServis(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string', 'max:20'],
            'jenis_sepeda' => ['required', 'string', 'max:255'],
            'tanggal_booking' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
        ], [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'jenis_sepeda.required' => 'Jenis sepeda wajib diisi.',
            'tanggal_booking.required' => 'Tanggal antar wajib diisi.',
            'keluhan.required' => 'Keluhan sepeda wajib diisi.',
        ]);

        do {
            $kodeServis = 'SV-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Service::where('kode_servis', $kodeServis)->exists());

        $service = Service::create([
            'kode_servis' => $kodeServis,
            'user_id' => Auth::id(),
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_wa' => $validated['no_wa'],
            'jenis_sepeda' => $validated['jenis_sepeda'],
            'keluhan' => $validated['keluhan'],
            'tanggal_booking' => $validated['tanggal_booking'],
            'estimasi_biaya' => 0,
            'status_pembayaran' => 'belum_lunas',
            'status_servis' => 'menunggu',
        ]);

        return back()
            ->with('success', 'Permintaan servis berhasil dikirim dengan kode ' . $service->kode_servis . '.')
            ->with('service_booking', $service);
    }

    public function cekStatus(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $order = null;
        $rental = null;
        $service = null;

        if ($kode !== '') {
            $order = Order::with('items.product')->where('kode_order', $kode)->first();
            $rental = Rental::with('product')->where('kode_sewa', $kode)->first();
            $service = Service::where('kode_servis', $kode)->first();
        }

        return view('cek-status', compact('kode', 'order', 'rental', 'service'));
    }
}