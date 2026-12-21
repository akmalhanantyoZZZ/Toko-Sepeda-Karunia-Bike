<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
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

        $requestedId = (int) $request->query('produk', $request->query('product_id', old('product_id', 0)));

        $selectedBike = $rentalBikes->first(function ($bike) use ($requestedId) {
            return $bike->id === $requestedId && $bike->stok_sewa > 0;
        }) ?? $rentalBikes->firstWhere('stok_sewa', '>', 0) ?? $rentalBikes->first();

        return view('Pelanggan.sewa-sepeda', compact('rentalBikes', 'selectedBike'));
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengajukan sewa sepeda.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'nama_lengkap' => ['required', 'string', 'max:255', Rule::in([Auth::user()->name])],
            'no_wa' => ['required', 'string', 'max:20', 'regex:'.User::POLA_NO_WA],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'durasi_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'metode_pembayaran' => ['required', 'in:QRIS,Transfer Bank BCA,Bayar di Toko'],
        ], [
            'product_id.required' => 'Silakan pilih unit sepeda yang tersedia.',
            'nama_lengkap.in' => 'Nama pemesan harus sesuai dengan nama akun Anda.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi sewa.',
            'no_wa.regex' => 'Nomor WhatsApp belum benar. Contoh: 0812-3456-7890.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
            'durasi_hari.min' => 'Durasi sewa minimal 1 hari.',
            'durasi_hari.max' => 'Durasi sewa maksimal 30 hari.',
        ]);

        try {
            $rental = DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active || ! $product->is_sewa || $product->stok_sewa < 1) {
                    throw new \RuntimeException('Maaf, unit sepeda ini baru saja habis disewa. Silakan pilih unit lain yang tersedia.');
                }

                do {
                    $kodeSewa = 'SW-'.strtoupper(Str::random(5));
                } while (Rental::where('kode_sewa', $kodeSewa)->exists());

                $durasi = (int) $validated['durasi_hari'];
                $totalHarga = (int) $product->harga_sewa_per_hari * $durasi;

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

                /** @var User|null $user */
                $user = Auth::user();
                if ($user && empty($user->no_wa)) {
                    $user->update(['no_wa' => $validated['no_wa']]);
                }

                return $rental;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route($rental->bisaDibayarOnline() ? 'pembayaran.show' : 'sewa.berhasil', $rental->kode_sewa);
    }

    public function berhasil(string $kodeSewa)
    {
        $rental = Rental::with(['product', 'user'])
            ->where('kode_sewa', $kodeSewa)
            ->firstOrFail();

        if (Auth::check() && Auth::id() !== $rental->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('Pelanggan.sewa-berhasil', compact('rental'));
    }

    public function formServis()
    {
        return view('Pelanggan.servis-sepeda');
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
            $kodeServis = 'SV-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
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
            ->with('success', 'Permintaan servis berhasil dikirim dengan kode '.$service->kode_servis.'.')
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

        return view('Pelanggan.cek-status', compact('kode', 'order', 'rental', 'service'));
    }
}
