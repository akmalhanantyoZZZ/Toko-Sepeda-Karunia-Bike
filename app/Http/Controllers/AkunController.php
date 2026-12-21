<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AkunController extends Controller
{
    /**
     * Tulisan dan warna status servis di kartu riwayat.
     *
     * @var array<string, array{string, string}>
     */
    private const STATUS_SERVIS = [
        'menunggu' => ['Antrean Masuk', 'menunggu'],
        'dikonfirmasi' => ['Cek Mekanik', 'berlangsung'],
        'dikerjakan' => ['Sedang Dikerjakan', 'berlangsung'],
        'selesai_servis' => ['Siap Diambil', 'selesai'],
        'sudah_diambil' => ['Selesai', 'selesai'],
        'dibatalkan' => ['Dibatalkan', 'dibatalkan'],
    ];

    /**
     * @var array<string, string>
     */
    private const WARNA_STATUS = [
        'diproses' => 'dikonfirmasi',
        'dikirim' => 'dikonfirmasi',
        'siap_diambil' => 'berlangsung',
        'sedang_disewa' => 'berlangsung',
        'selesai' => 'selesai',
        'dibatalkan' => 'dibatalkan',
    ];

    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $pesanan = Order::query()->with('items.product')->where('user_id', $userId)->get()->toBase()
            ->map(fn (Order $order): array => [
                'jenis' => 'Pesanan',
                'kode' => $order->kode_order,
                'judul' => $order->items->map(fn ($item) => $item->product->nama_produk)->implode(' + '),
                'keterangan' => $order->created_at->translatedFormat('j M Y').' • '.$order->metode_pembayaran,
                'biaya' => $order->total_harga,
                'status' => Order::LABEL_STATUS[$order->status_pesanan],
                'warna' => self::WARNA_STATUS[$order->status_pesanan] ?? 'menunggu',
                'dibuat' => $order->created_at,
            ]);

        $sewa = Rental::query()->with('product')->where('user_id', $userId)->get()->toBase()
            ->map(fn (Rental $rental): array => [
                'jenis' => 'Sewa',
                'kode' => $rental->kode_sewa,
                'judul' => 'Sewa '.$rental->product->nama_produk,
                'keterangan' => $rental->jadwal(),
                'biaya' => $rental->total_harga,
                'status' => Rental::LABEL_STATUS[$rental->status_sewa],
                'warna' => self::WARNA_STATUS[$rental->status_sewa] ?? 'menunggu',
                'dibuat' => $rental->created_at,
            ]);

        $servis = Service::query()->where('user_id', $userId)->get()->toBase()
            ->map(fn (Service $service): array => [
                'jenis' => 'Servis',
                'kode' => $service->kode_servis,
                'judul' => 'Servis '.$service->jenis_sepeda,
                'keterangan' => $service->estimasi_selesai
                    ? 'Estimasi selesai: '.Carbon::parse($service->estimasi_selesai)->translatedFormat('j M Y')
                    : 'Antar: '.Carbon::parse($service->tanggal_booking)->translatedFormat('j M Y'),
                'biaya' => $service->estimasi_biaya,
                'status' => self::STATUS_SERVIS[$service->status_servis][0],
                'warna' => self::STATUS_SERVIS[$service->status_servis][1],
                'dibuat' => $service->created_at,
            ]);

        return view('Pelanggan.akun-saya', [
            'riwayat' => $pesanan->concat($sewa)->concat($servis)->sortByDesc('dibuat')->values(),
        ]);
    }

    public function updateNoWa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_wa' => ['required', 'string', 'max:20', 'regex:'.User::POLA_NO_WA],
        ], [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.max' => 'Nomor WhatsApp terlalu panjang.',
            'no_wa.regex' => 'Nomor WhatsApp belum benar. Contoh: 0812-3456-7890.',
        ]);

        $request->user()->update($validated);

        return redirect()->route('akun.index')->with('success', 'Nomor WhatsApp berhasil disimpan.');
    }
}
