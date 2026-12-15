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
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $tipe = null;
        $hasil = null;
        $notFound = false;

        if ($kode !== '') {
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

            if (!$hasil) {
                $notFound = true;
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

        return view('cek-status', compact(
            'kode',
            'tipe',
            'hasil',
            'notFound',
            'myOrders',
            'myRentals',
            'myServices'
        ));
    }
}