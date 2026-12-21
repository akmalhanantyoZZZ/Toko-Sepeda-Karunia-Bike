<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $bookedService = null;
        $kode = session('booked_service_kode') ?? $request->query('kode');

        if ($kode) {
            $bookedService = Service::where('kode_servis', $kode)->first();
        }

        return view('Pelanggan.servis-sepeda', compact('bookedService'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string', 'max:20', 'regex:'.User::POLA_NO_WA],
            'jenis_sepeda' => ['required', 'string', 'max:255'],
            'tanggal_booking' => ['required', 'date', 'after_or_equal:today'],
            'keluhan' => ['required', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.regex' => 'Nomor WhatsApp belum benar. Contoh: 0812-3456-7890.',
            'jenis_sepeda.required' => 'Jenis atau merek sepeda wajib diisi.',
            'tanggal_booking.after_or_equal' => 'Tanggal antar minimal hari ini.',
            'keluhan.required' => 'Keluhan sepeda wajib diisi.',
        ]);

        do {
            $kodeServis = 'SV-'.strtoupper(Str::random(5));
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

        $user = Auth::user();
        if ($user && empty($user->no_wa)) {
            $user->update(['no_wa' => $validated['no_wa']]);
        }

        return redirect()
            ->route('servis.index')
            ->with('booked_service_kode', $service->kode_servis)
            ->with('success', 'Permintaan servis berhasil dikirim dengan kode '.$service->kode_servis.'.');
    }
}
