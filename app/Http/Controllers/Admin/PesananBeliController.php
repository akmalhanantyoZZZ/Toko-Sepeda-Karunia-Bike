<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananBeliController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const LABEL_ONGKIR = [
        'ambil_toko' => 'Ongkir (Ambil di Toko)',
        'kurir_toko' => 'Ongkir Kurir Toko',
        'jne' => 'Ongkir JNE',
        'jnt' => 'Ongkir J&T',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');
        $tanggalFilter = (string) $request->query('tanggal', '');
        if (! Carbon::hasFormat($tanggalFilter, 'Y-m-d')) {
            $tanggalFilter = '';
        }

        $pesanan = Order::query()
            ->with(['user', 'items.product'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('kode_order', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $user) => $user->whereLike('name', "%{$search}%"));
                });
            })
            ->when(isset(Order::LABEL_STATUS[$statusFilter]), fn (Builder $query) => $query->where('status_pesanan', $statusFilter))
            ->when($tanggalFilter !== '', fn (Builder $query) => $query->whereDate('created_at', $tanggalFilter))
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesanan-beli.index', [
            'pesanan' => $pesanan,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'tanggalFilter' => $tanggalFilter,
            'labelStatus' => Order::LABEL_STATUS,
        ]);
    }

    public function show(string $kode): View
    {
        $order = Order::query()->with(['user', 'items.product'])->where('kode_order', $kode)->firstOrFail();

        $pesanan = [
            'kode' => $order->kode_order,
            'nama_pelanggan' => $order->user->name,
            'no_whatsapp' => $order->no_wa,
            'alamat_pengiriman' => $order->alamat_pengiriman ?: '-',
            'status_pesanan' => Order::LABEL_STATUS[$order->status_pesanan],
            'nomor_resi' => (string) $order->nomor_resi,
            'metode_pembayaran' => $order->metode_pembayaran,
            'status_pembayaran' => Order::LABEL_PEMBAYARAN[$order->status_pembayaran],
            'catatan' => $order->catatan ?: 'Tidak ada catatan',
            'items' => $order->items->map(fn (OrderItem $item): array => [
                'nama' => "{$item->product->nama_produk} (x{$item->qty})",
                'harga' => $item->harga_satuan * $item->qty,
            ])->all(),
            'label_ongkir' => self::LABEL_ONGKIR[$order->metode_pengiriman],
            'ongkir' => $order->ongkir,
            'total' => $order->total_harga,
        ];

        $waNumber = preg_replace('/\D+/', '', $pesanan['no_whatsapp']);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
        $waText = urlencode("Halo {$pesanan['nama_pelanggan']}, konfirmasi pesanan {$pesanan['kode']} dari Karunia Bike Purwokerto.");
        $waUrl = "https://wa.me/{$waNumber}?text={$waText}";

        return view('admin.pesanan-beli.show', [
            'pesanan' => $pesanan,
            'waUrl' => $waUrl,
            'opsiStatus' => array_values(Order::LABEL_STATUS),
        ]);
    }

    public function updateStatus(Request $request, string $kode): RedirectResponse
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', Rule::in(Order::LABEL_STATUS)],
            'nomor_resi' => ['nullable', 'string', 'max:120'],
        ]);

        $statusBaru = array_search($validated['status_pesanan'], Order::LABEL_STATUS, true);
        $nomorResi = $validated['nomor_resi'] ?? null;

        $order = DB::transaction(function () use ($kode, $statusBaru, $nomorResi): ?Order {
            $order = Order::query()->with('items')->where('kode_order', $kode)->lockForUpdate()->firstOrFail();

            $sudahBatal = $order->status_pesanan === 'dibatalkan';
            $akanBatal = $statusBaru === 'dibatalkan';

            if ($sudahBatal !== $akanBatal) {
                $products = Product::query()->whereKey($order->items->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');

                if ($sudahBatal && $order->items->contains(fn (OrderItem $item): bool => $products[$item->product_id]->stok < $item->qty)) {
                    return null;
                }

                foreach ($order->items as $item) {
                    $products[$item->product_id]->increment('stok', $akanBatal ? $item->qty : -$item->qty);
                }
            }

            $perubahan = ['status_pesanan' => $statusBaru, 'nomor_resi' => $nomorResi];
            if ($statusBaru === 'selesai' && $order->status_pembayaran === 'menunggu') {
                $perubahan += ['status_pembayaran' => 'lunas', 'waktu_bayar' => now()];
            }
            $order->update($perubahan);

            return $order;
        });

        if (! $order) {
            return back()->with('error', 'Status tidak diubah karena stok barangnya sudah tidak cukup untuk mengaktifkan pesanan ini lagi.');
        }

        return redirect()
            ->route('admin.pesanan-beli.show', ['kode' => $kode])
            ->with('success', "Status pesanan {$kode} berhasil disimpan."
                .($order->wasChanged('status_pembayaran') ? ' Pembayarannya ikut ditandai lunas.' : ''));
    }
}
