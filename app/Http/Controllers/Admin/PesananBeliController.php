<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PesananBeliController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $pesanan = Order::query()
            ->with(['user', 'items.product'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('kode_order', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $user) => $user->whereLike('name', "%{$search}%"));
                });
            })
            ->when(isset(Order::LABEL_STATUS[$statusFilter]), fn (Builder $query) => $query->where('status_pesanan', $statusFilter))
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesanan-beli.index', [
            'pesanan' => $pesanan,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'labelStatus' => Order::LABEL_STATUS,
        ]);
    }

    public function show(Request $request, string $kode = 'BL-0021')
    {
        $pesanan = [
            'kode' => $kode ?: 'BL-0021',
            'nama_pelanggan' => 'Alinda Cahyani',
            'no_whatsapp' => '0812-3456-7890',
            'alamat_pengiriman' => 'Jl. Prof. Dr. Suharso No. 28, Arcawinangun, Purwokerto Timur',
            'status_pesanan' => session('pesanan_status_'.($kode ?: 'BL-0021'), 'Diproses'),
            'nomor_resi' => session('pesanan_resi_'.($kode ?: 'BL-0021'), ''),
            'items' => [
                [
                    'nama' => 'Polygon Xtrada 7 2026 (x1)',
                    'harga' => 6850000,
                ],
                [
                    'nama' => 'Helm Pacific Aero Pro (x1)',
                    'harga' => 385000,
                ],
            ],
            'ongkir' => 15000,
            'total' => 7250000,
        ];

        if (Schema::hasTable('orders')) {
            $row = DB::table('orders')
                ->where('kode_order', $kode)
                ->orWhere('id', $kode)
                ->first();

            if ($row) {
                $pesanan['kode'] = $row->kode_order ?? $pesanan['kode'];
                $pesanan['nama_pelanggan'] = $row->nama_penerima ?? $row->nama_pelanggan ?? $pesanan['nama_pelanggan'];
                $pesanan['no_whatsapp'] = $row->no_wa ?? $row->no_whatsapp ?? $row->telepon ?? $pesanan['no_whatsapp'];
                $pesanan['alamat_pengiriman'] = $row->alamat ?? $row->alamat_pengiriman ?? $pesanan['alamat_pengiriman'];
                $pesanan['status_pesanan'] = session(
                    'pesanan_status_'.$pesanan['kode'],
                    ucfirst(str_replace('_', ' ', (string) ($row->status_pesanan ?? $row->status ?? 'Diproses')))
                );
                $pesanan['nomor_resi'] = session(
                    'pesanan_resi_'.$pesanan['kode'],
                    (string) ($row->nomor_resi ?? $row->resi ?? '')
                );
                if (isset($row->total_harga) && (int) $row->total_harga > 0) {
                    $pesanan['total'] = (int) $row->total_harga;
                }
            }
        }

        $waNumber = preg_replace('/\D+/', '', $pesanan['no_whatsapp']);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
        $waText = urlencode("Halo {$pesanan['nama_pelanggan']}, konfirmasi pesanan {$pesanan['kode']} dari Karunia Bike Purwokerto.");
        $waUrl = "https://wa.me/{$waNumber}?text={$waText}";

        $opsiStatus = ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];

        return view('admin.pesanan-beli.show', compact('pesanan', 'waUrl', 'opsiStatus'));
    }

    public function updateStatus(Request $request, string $kode)
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', 'string', 'max:100'],
            'nomor_resi' => ['nullable', 'string', 'max:120'],
        ]);

        session([
            'pesanan_status_'.$kode => $validated['status_pesanan'],
            'pesanan_resi_'.$kode => trim((string) ($validated['nomor_resi'] ?? '')),
        ]);

        if (Schema::hasTable('orders')) {
            $query = DB::table('orders')->where('kode_order', $kode);
            if ($query->exists()) {
                $updateData = [];
                if (Schema::hasColumn('orders', 'status_pesanan')) {
                    $updateData['status_pesanan'] = strtolower(str_replace(' ', '_', $validated['status_pesanan']));
                } elseif (Schema::hasColumn('orders', 'status')) {
                    $updateData['status'] = strtolower(str_replace(' ', '_', $validated['status_pesanan']));
                }
                if (Schema::hasColumn('orders', 'nomor_resi')) {
                    $updateData['nomor_resi'] = trim((string) ($validated['nomor_resi'] ?? ''));
                }
                if (! empty($updateData)) {
                    $query->update($updateData);
                }
            }
        }

        return redirect()
            ->route('admin.pesanan-beli.show', ['kode' => $kode])
            ->with('success', 'Perubahan status pesanan berhasil disimpan.');
    }
}
