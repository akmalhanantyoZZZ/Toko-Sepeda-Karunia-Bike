<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtolower(trim((string) $request->query('status', '')));

        $query = Service::query();

        if ($statusFilter !== '' && $statusFilter !== 'semua' && Schema::hasColumn('services', 'status_servis')) {
            if ($statusFilter === 'dikerjakan') {
                $query->whereIn('status_servis', ['dikerjakan', 'diproses', '3']);
            } elseif ($statusFilter === 'antrean') {
                $query->whereIn('status_servis', ['menunggu', 'antrean', 'antrean_masuk', '1']);
            } elseif ($statusFilter === 'cek') {
                $query->whereIn('status_servis', ['dikonfirmasi', 'cek_mekanik', 'dicek', '2']);
            } elseif ($statusFilter === 'selesai') {
                $query->whereIn('status_servis', ['selesai_servis', 'sudah_diambil', 'selesai', 'siap_diambil', '4']);
            } else {
                $query->where('status_servis', $statusFilter);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $like = '%'.$search.'%';
                if (Schema::hasColumn('services', 'kode_servis')) {
                    $q->orWhere('kode_servis', 'like', $like);
                }
                if (Schema::hasColumn('services', 'nama_pelanggan')) {
                    $q->orWhere('nama_pelanggan', 'like', $like);
                }
                if (Schema::hasColumn('services', 'jenis_sepeda')) {
                    $q->orWhere('jenis_sepeda', 'like', $like);
                }
            });
        }

        $items = $query->orderBy('id')->get()->map(function ($row) {
            $st = strtolower((string) ($row->status_servis ?? 'menunggu'));
            $isDikerjakan = in_array($st, ['dikerjakan', 'diproses', '3'], true);
            $isSelesai = in_array($st, ['selesai_servis', 'sudah_diambil', 'selesai', 'siap_diambil', '4'], true);

            $statusLabel = match (true) {
                $isDikerjakan => 'Dikerjakan',
                $isSelesai => 'Selesai',
                $st === 'dibatalkan' => 'Dibatalkan',
                in_array($st, ['dikonfirmasi', 'cek_mekanik', 'dicek', '2'], true) => 'Cek Mekanik',
                default => 'Antrean Masuk',
            };

            $tanggalAntar = isset($row->tanggal_booking)
                ? Carbon::parse($row->tanggal_booking)->translatedFormat('j M Y')
                : (isset($row->created_at) ? Carbon::parse($row->created_at)->translatedFormat('j M Y') : '5 Des 2026');

            $estimasi = isset($row->estimasi_selesai)
                ? Carbon::parse($row->estimasi_selesai)->translatedFormat('j M Y')
                : '-';

            $keluhan = $row->keluhan ?? '-';

            return (object) [
                'id' => $row->id,
                'kode' => $row->kode_servis ?? ('SV-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                'pelanggan' => $row->nama_pelanggan ?? 'Pelanggan',
                'sepeda' => $row->jenis_sepeda ?? 'Unit Sepeda',
                'keluhan' => $keluhan,
                'tanggal_antar' => $tanggalAntar,
                'status_label' => $statusLabel,
                'status_key' => match (true) {
                    $isDikerjakan => 'dikerjakan',
                    $isSelesai => 'selesai',
                    $st === 'dibatalkan' => 'dibatalkan',
                    default => 'antrean',
                },
                'estimasi' => $estimasi,
                'detail_url' => route('admin.servis.show', $row->id),
            ];
        });

        return view('admin.servis.index', compact('items', 'search', 'statusFilter'));
    }

    public function showByKode(string $kode)
    {
        $service = Service::where('kode_servis', strtoupper(trim($kode)))->firstOrFail();

        return view('admin.servis.show', compact('service'));
    }

    public function show(Service $service)
    {
        return view('admin.servis.show', compact('service'));
    }

    public function updateByKode(Request $request, string $kode)
    {
        $service = Service::where('kode_servis', strtoupper(trim($kode)))->firstOrFail();

        return $this->update($request, $service);
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'batalkan' => ['sometimes', 'accepted'],
            'tahap_servis' => ['exclude_with:batalkan', 'required', 'integer', 'in:1,2,3,4'],
            'estimasi_selesai' => ['nullable', 'date'],
            'biaya_servis' => ['required', 'integer', 'min:0', 'max:100000000'],
            'catatan_mekanik' => ['nullable', 'string', 'max:1000'],
        ], [
            'tahap_servis.required' => 'Pilih dulu tahap servisnya.',
            'estimasi_selesai.date' => 'Tanggal estimasi selesai tidak dikenal.',
            'biaya_servis.required' => 'Biaya servis wajib diisi.',
            'biaya_servis.integer' => 'Biaya servis harus berupa angka bulat tanpa titik atau koma.',
            'biaya_servis.max' => 'Biaya servis paling banyak Rp 100.000.000.',
            'catatan_mekanik.max' => 'Catatan progres paling banyak 1000 karakter.',
            'biaya_servis.min' => 'Biaya servis tidak boleh kurang dari 0.',
        ]);

        $statusServis = match ((int) ($validated['tahap_servis'] ?? 0)) {
            1 => 'menunggu',
            2 => 'dikonfirmasi',
            3 => 'dikerjakan',
            4 => 'selesai_servis',
            default => 'dibatalkan',
        };

        $dataUpdate = [
            'status_servis' => $statusServis,
            'estimasi_biaya' => (int) $validated['biaya_servis'],
        ];

        if (Schema::hasColumn('services', 'estimasi_selesai')) {
            $dataUpdate['estimasi_selesai'] = $validated['estimasi_selesai'] ?? null;
        }

        if (Schema::hasColumn('services', 'catatan_mekanik')) {
            $dataUpdate['catatan_mekanik'] = $validated['catatan_mekanik'] ?? null;
        } elseif (Schema::hasColumn('services', 'catatan')) {
            $dataUpdate['catatan'] = $validated['catatan_mekanik'] ?? null;
        }

        $service->update($dataUpdate);

        return redirect()
            ->route('admin.servis.show', $service->id)
            ->with('success', "Progres servis {$service->kode_servis} berhasil disimpan.");
    }
}
