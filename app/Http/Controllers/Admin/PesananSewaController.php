<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananSewaController extends Controller
{
    /**
     * Status yang berarti unit sudah ada di toko lagi, jadi stok sewanya dikembalikan.
     *
     * @var list<string>
     */
    private const STATUS_UNIT_KEMBALI = ['selesai', 'dibatalkan'];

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
            'metode_pembayaran' => $rental->metode_pembayaran ?: '-',
            'status_pembayaran' => Order::LABEL_PEMBAYARAN[$rental->status_pembayaran],
            'catatan_admin' => (string) $rental->catatan_admin,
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

        $statusBaru = array_search($validated['status_sewa'], Rental::LABEL_STATUS, true);
        $catatanAdmin = $validated['catatan_admin'] ?? null;

        $rental = DB::transaction(function () use ($kode, $statusBaru, $catatanAdmin): ?Rental {
            $rental = Rental::query()->where('kode_sewa', $kode)->lockForUpdate()->firstOrFail();
            $product = $rental->product()->lockForUpdate()->firstOrFail();

            $sudahKembali = in_array($rental->status_sewa, self::STATUS_UNIT_KEMBALI, true);
            $akanKembali = in_array($statusBaru, self::STATUS_UNIT_KEMBALI, true);

            if ($akanKembali && ! $sudahKembali) {
                $product->increment('stok_sewa');
            } elseif ($sudahKembali && ! $akanKembali) {
                if ($product->stok_sewa < 1) {
                    return null;
                }

                $product->decrement('stok_sewa');
            }

            $perubahan = ['status_sewa' => $statusBaru, 'catatan_admin' => $catatanAdmin];
            if ($statusBaru === 'selesai' && $rental->status_pembayaran === 'menunggu') {
                $perubahan += ['status_pembayaran' => 'lunas', 'waktu_bayar' => now()];
            }
            $rental->update($perubahan);

            return $rental;
        });

        if (! $rental) {
            return back()->with('error', 'Status tidak diubah karena semua unit sepeda ini sedang disewa orang lain.');
        }

        return redirect()
            ->route('admin.pesanan-sewa.show', ['kode' => $rental->kode_sewa])
            ->with('success', "Status sewa {$rental->kode_sewa} berhasil disimpan."
                .($rental->wasChanged('status_pembayaran') ? ' Pembayarannya ikut ditandai lunas.' : ''));
    }
}
