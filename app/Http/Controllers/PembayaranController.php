<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Belum terhubung ke bank atau e-wallet: pesanan langsung dicatat lunas saat pelanggan menekan tombol bayar.
 */
class PembayaranController extends Controller
{
    /**
     * @var array<string, array{nama: string, keterangan: string|null, ikon: string}>
     */
    private const METODE = [
        'qris' => ['nama' => 'QRIS', 'keterangan' => 'GoPay, OVO, DANA, ShopeePay, LinkAja, BCA Mobile', 'ikon' => 'qr_code_2'],
        'va' => ['nama' => 'Virtual Account', 'keterangan' => 'BCA, BNI, Mandiri', 'ikon' => 'account_balance'],
        'gopay' => ['nama' => 'GoPay', 'keterangan' => null, 'ikon' => 'account_balance_wallet'],
        'shopeepay' => ['nama' => 'ShopeePay', 'keterangan' => null, 'ikon' => 'payments'],
        'kartu' => ['nama' => 'Kartu Kredit / Debit', 'keterangan' => null, 'ikon' => 'credit_card'],
    ];

    public function show(Request $request, string $kode): View|RedirectResponse
    {
        $transaksi = $this->cariTransaksi($request, $kode);

        if (! $transaksi->bisaDibayarOnline()) {
            return $this->keHalamanHasil($transaksi);
        }

        return view('Pelanggan.pembayaran', [
            'kode' => $transaksi->kode_order ?? $transaksi->kode_sewa,
            'transaksi' => $transaksi,
            'daftarMetode' => self::METODE,
            'metodeAwal' => $transaksi->metode_pembayaran === 'Transfer Bank BCA' ? 'va' : 'qris',
        ]);
    }

    public function bayar(Request $request, string $kode): RedirectResponse
    {
        $validated = $request->validate([
            'metode' => ['required', Rule::in(array_keys(self::METODE))],
        ], [
            'metode.required' => 'Pilih dulu metode pembayarannya.',
            'metode.in' => 'Metode pembayaran tidak dikenal.',
        ]);

        $transaksi = DB::transaction(function () use ($request, $kode, $validated): Order|Rental {
            $transaksi = $this->cariTransaksi($request, $kode, true);

            if ($transaksi->bisaDibayarOnline()) {
                $transaksi->update([
                    'metode_pembayaran' => self::METODE[$validated['metode']]['nama'],
                    'status_pembayaran' => 'lunas',
                    'waktu_bayar' => now(),
                ]);
            }

            return $transaksi;
        });

        return $this->keHalamanHasil($transaksi);
    }

    private function cariTransaksi(Request $request, string $kode, bool $kunci = false): Order|Rental
    {
        $cari = fn (Builder $query, string $kolom): Order|Rental|null => $query
            ->where($kolom, $kode)
            ->where('user_id', $request->user()->id)
            ->when($kunci, fn (Builder $query) => $query->lockForUpdate())
            ->first();

        return $cari(Order::query(), 'kode_order') ?? $cari(Rental::query(), 'kode_sewa') ?? abort(404);
    }

    private function keHalamanHasil(Order|Rental $transaksi): RedirectResponse
    {
        if ($transaksi->status_pembayaran !== 'lunas' && ! isset(Order::BAYAR_LANGSUNG[$transaksi->metode_pembayaran])) {
            return redirect()->route('cek-status', ['kode' => $transaksi->kode_order ?? $transaksi->kode_sewa]);
        }

        return $transaksi instanceof Order
            ? redirect()->route('checkout.berhasil', $transaksi->kode_order)
            : redirect()->route('sewa.berhasil', $transaksi->kode_sewa);
    }
}
