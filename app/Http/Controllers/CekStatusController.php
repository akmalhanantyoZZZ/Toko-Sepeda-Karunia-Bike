<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rental;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekStatusController extends Controller
{
    public function index(Request $request)
    {
        $isSearch = $request->isMethod('POST');
        $validated = $isSearch ? $request->validate([
            'kode' => ['required', 'string', 'max:30'],
            'no_wa' => ['required', 'string', 'max:20'],
        ]) : [];
        $queryKode = $request->query('kode');
        $kode = $isSearch
            ? strtoupper(trim($validated['kode']))
            : (is_string($queryKode) ? strtoupper(trim($queryKode)) : '');
        $noWa = $validated['no_wa'] ?? Auth::user()?->no_wa ?? '';
        $tipe = null;
        $hasil = null;
        $notFound = false;

        if (($isSearch || Auth::check()) && $kode !== '') {
            if (str_starts_with($kode, 'BL-')) {
                $hasil = Order::with(['items.product', 'user'])->where('kode_order', $kode)->first();
                $tipe = $hasil ? 'order' : null;
            } elseif (str_starts_with($kode, 'SW-')) {
                $hasil = Rental::with(['product', 'user'])->where('kode_sewa', $kode)->first();
                $tipe = $hasil ? 'rental' : null;
            } elseif (str_starts_with($kode, 'SV-')) {
                $hasil = Service::with('user')->where('kode_servis', $kode)->first();
                $tipe = $hasil ? 'service' : null;
            } else {
                if ($order = Order::with(['items.product', 'user'])->where('kode_order', $kode)->first()) {
                    $hasil = $order;
                    $tipe = 'order';
                } elseif ($rental = Rental::with(['product', 'user'])->where('kode_sewa', $kode)->first()) {
                    $hasil = $rental;
                    $tipe = 'rental';
                } elseif ($service = Service::with('user')->where('kode_servis', $kode)->first()) {
                    $hasil = $service;
                    $tipe = 'service';
                }
            }

            // Transaksi milik akun yang sedang login bisa dibuka langsung dari riwayat tanpa mengetik nomor WA.
            $bolehDilihat = $hasil && ($isSearch
                ? $this->phoneNumbersMatch($hasil->no_wa, $noWa)
                : $hasil->user_id === Auth::id());

            if (! $bolehDilihat) {
                $hasil = null;
                $tipe = null;
                $notFound = $isSearch;
            } elseif (! $isSearch) {
                $noWa = $hasil->no_wa;
            }
        }

        if (Auth::check()) {
            $myOrders = Order::with('items.product')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            $myRentals = Rental::with('product')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            $myServices = Service::where('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            $myOrders = collect();
            $myRentals = collect();
            $myServices = collect();
        }

        return view('Pelanggan.cek-status', compact(
            'kode',
            'noWa',
            'tipe',
            'hasil',
            'notFound',
            'myOrders',
            'myRentals',
            'myServices'
        ));
    }

    private function phoneNumbersMatch(?string $storedNumber, string $submittedNumber): bool
    {
        $storedDigits = preg_replace('/\D+/', '', $storedNumber ?? '') ?? '';
        $submittedDigits = preg_replace('/\D+/', '', $submittedNumber) ?? '';

        if (str_starts_with($storedDigits, '62')) {
            $storedDigits = '0'.substr($storedDigits, 2);
        }

        if (str_starts_with($submittedDigits, '62')) {
            $submittedDigits = '0'.substr($submittedDigits, 2);
        }

        return $storedDigits !== '' && $storedDigits === $submittedDigits;
    }
}
