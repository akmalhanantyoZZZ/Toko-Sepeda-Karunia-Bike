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

        $items = collect();

        if (Schema::hasTable('services') && Service::query()->exists()) {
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
                    in_array($st, ['dikonfirmasi', 'cek_mekanik', 'dicek', '2'], true) => 'Cek Mekanik',
                    default => 'Antrean Masuk',
                };

                $tanggalAntar = isset($row->tanggal_booking)
                    ? Carbon::parse($row->tanggal_booking)->translatedFormat('j M Y')
                    : (isset($row->created_at) ? Carbon::parse($row->created_at)->translatedFormat('j M Y') : '5 Des 2026');

                $estimasi = isset($row->estimasi_selesai)
                    ? Carbon::parse($row->estimasi_selesai)->translatedFormat('j M Y')
                    : '-';

                $keluhan = $row->catatan_mekanik ?? $row->catatan ?? $row->keluhan ?? '-';

                return (object) [
                    'id' => $row->id,
                    'kode' => $row->kode_servis ?? ('SV-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                    'pelanggan' => $row->nama_pelanggan ?? 'Pelanggan',
                    'sepeda' => $row->jenis_sepeda ?? 'Unit Sepeda',
                    'keluhan' => $keluhan,
                    'tanggal_antar' => $tanggalAntar,
                    'status_label' => $statusLabel,
                    'status_key' => $isDikerjakan ? 'dikerjakan' : ($isSelesai ? 'selesai' : 'antrean'),
                    'estimasi' => $estimasi,
                    'detail_url' => route('admin.servis.show', $row->id),
                ];
            });
        } else {
            $items = collect([
                (object) [
                    'id' => null,
                    'kode' => 'SV-0007',
                    'pelanggan' => 'Alin',
                    'sepeda' => 'Polygon Xtrada 7',
                    'keluhan' => 'Penggantian rantai & setel rem',
                    'tanggal_antar' => '5 Des 2026',
                    'status_label' => 'Dikerjakan',
                    'status_key' => 'dikerjakan',
                    'estimasi' => '7 Des 2026',
                    'detail_url' => route('admin.servis.show-kode', ['kode' => 'SV-0007']),
                ],
                (object) [
                    'id' => null,
                    'kode' => 'SV-0008',
                    'pelanggan' => 'Bagus Setiawan',
                    'sepeda' => 'United Trifold 8S',
                    'keluhan' => 'Servis rutin & ganti ban dalam',
                    'tanggal_antar' => '6 Des 2026',
                    'status_label' => 'Antrean Masuk',
                    'status_key' => 'antrean',
                    'estimasi' => '8 Des 2026',
                    'detail_url' => route('admin.servis.show-kode', ['kode' => 'SV-0008']),
                ],
            ]);

            if ($statusFilter !== '' && $statusFilter !== 'semua') {
                $items = $items->filter(fn ($item) => $item->status_key === $statusFilter)->values();
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $items = $items->filter(function ($item) use ($needle) {
                    return str_contains(mb_strtolower($item->kode), $needle)
                        || str_contains(mb_strtolower($item->pelanggan), $needle)
                        || str_contains(mb_strtolower($item->sepeda), $needle);
                })->values();
            }
        }

        return view('admin.servis.index', compact('items', 'search', 'statusFilter'));
    }

    public function showByKode(string $kode)
    {
        $kodeBersih = strtoupper(trim($kode));
        $service = null;

        if (Schema::hasTable('services')) {
            if (Schema::hasColumn('services', 'kode_servis')) {
                $service = Service::whereRaw('UPPER(kode_servis) = ?', [$kodeBersih])->first();
            }

            if (! $service && preg_match('/^SV-0*(\d+)$/i', $kodeBersih, $matches)) {
                $service = Service::find((int) $matches[1]);
            }
        }

        if (! $service) {
            $service = (object) [
                'id' => null,
                'kode_servis' => $kodeBersih !== '' ? $kodeBersih : 'SV-0007',
                'nama_pelanggan' => 'Alin',
                'no_wa' => '081234567890',
                'jenis_sepeda' => 'Polygon Xtrada 7',
                'tanggal_booking' => '2026-12-05',
                'keluhan' => 'Rantai loncat saat pindah gigi dan rem belakang kurang pakem.',
                'status_servis' => 'dikerjakan',
                'estimasi_selesai' => '2026-12-07',
                'estimasi_biaya' => 85000,
                'catatan_mekanik' => 'Penggantian rantai dan setel rem',
            ];
        }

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
            'tahap_servis' => ['required', 'integer', 'in:1,2,3,4'],
            'estimasi_selesai' => ['nullable', 'date'],
            'biaya_servis' => ['required', 'integer', 'min:0'],
            'catatan_mekanik' => ['nullable', 'string', 'max:1000'],
        ], [
            'tahap_servis.required' => 'Tahap servis wajib dipilih.',
            'biaya_servis.required' => 'Biaya servis wajib diisi.',
            'biaya_servis.min' => 'Biaya servis tidak boleh kurang dari 0.',
        ]);

        $statusServis = match ((int) $validated['tahap_servis']) {
            1 => 'menunggu',
            2 => 'dikonfirmasi',
            3 => 'dikerjakan',
            4 => 'selesai_servis',
            default => 'menunggu',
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
            ->with('success', 'Data servis '.($service->kode_servis ?? ('SV-'.$service->id)).' berhasil diperbarui.');
    }
}
