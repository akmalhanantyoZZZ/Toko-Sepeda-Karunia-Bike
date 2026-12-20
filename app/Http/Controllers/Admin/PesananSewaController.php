<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananSewaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $pesanan = Rental::query()
            ->with(['user', 'product'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('kode_sewa', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $user) => $user->whereLike('name', "%{$search}%"));
                });
            })
            ->when(isset(Rental::LABEL_STATUS[$statusFilter]), fn (Builder $query) => $query->where('status_sewa', $statusFilter))
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesanan-sewa.index', [
            'pesanan' => $pesanan,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'labelStatus' => Rental::LABEL_STATUS,
        ]);
    }

    public function show(string $kode): View
    {
        $rental = Rental::query()->with(['user', 'product'])->where('kode_sewa', $kode)->firstOrFail();

        $sewa = [
            'kode' => $rental->kode_sewa,
            'pelanggan' => $rental->user->name,
            'no_whatsapp' => $rental->no_wa,
            'sepeda' => $rental->product->nama_produk,
            'jadwal_sewa' => $rental->jadwal(),
            'total' => $rental->total_harga,
            'status_sewa' => Rental::LABEL_STATUS[$rental->status_sewa],
            'catatan_admin' => (string) session('sewa_catatan_'.$rental->kode_sewa, ''),
        ];

        $waNumber = preg_replace('/\D+/', '', $sewa['no_whatsapp']);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
        $waText = urlencode("Halo {$sewa['pelanggan']}, konfirmasi penyewaan unit {$sewa['sepeda']} ({$sewa['kode']}) jadwal {$sewa['jadwal_sewa']} di Karunia Bike Purwokerto.");
        $waUrl = "https://wa.me/{$waNumber}?text={$waText}";

        $langkahAksi = [
            [
                'key' => 'Dikonfirmasi',
                'label' => '1. Konfirmasi Pesanan',
                'icon' => 'arrow_forward',
            ],
            [
                'key' => 'Sedang Disewa',
                'label' => '2. Tandai Sedang Disewa',
                'icon' => 'pedal_bike',
            ],
            [
                'key' => 'Selesai',
                'label' => '3. Tandai Selesai (Sepeda Kembali)',
                'icon' => 'check_circle',
            ],
        ];

        return view('admin.pesanan-sewa.show', compact('sewa', 'waUrl', 'langkahAksi'));
    }

    public function updateStatus(Request $request, string $kode): RedirectResponse
    {
        $validated = $request->validate([
            'status_sewa' => ['required', Rule::in(Rental::LABEL_STATUS)],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $rental = Rental::query()->where('kode_sewa', $kode)->firstOrFail();
        $rental->update(['status_sewa' => array_search($validated['status_sewa'], Rental::LABEL_STATUS, true)]);

        session(['sewa_catatan_'.$rental->kode_sewa => trim((string) ($validated['catatan_admin'] ?? ''))]);

        return redirect()
            ->route('admin.pesanan-sewa.show', ['kode' => $rental->kode_sewa])
            ->with('success', 'Status sewa dan catatan admin berhasil disimpan.');
    }
}
