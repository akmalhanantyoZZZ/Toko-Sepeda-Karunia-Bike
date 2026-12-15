<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $allServices = Service::latest()->get();

        $counts = [
            'semua'          => $allServices->count(),
            'menunggu'       => $allServices->filter(fn ($s) => in_array($this->resolveStep($s->step ?? $s->status_servis ?? 1), [1, 2], true))->count(),
            'dikerjakan'     => $allServices->filter(fn ($s) => $this->resolveStep($s->step ?? $s->status_servis ?? 1) === 3)->count(),
            'selesai_servis' => $allServices->filter(fn ($s) => $this->resolveStep($s->step ?? $s->status_servis ?? 1) === 4 && strtolower((string) ($s->status_servis ?? '')) !== 'sudah_diambil')->count(),
            'sudah_diambil'  => $allServices->filter(fn ($s) => strtolower((string) ($s->status_servis ?? '')) === 'sudah_diambil')->count(),
        ];

        $filteredServices = $allServices->filter(function ($service) use ($status, $search) {
            $step = $this->resolveStep($service->step ?? $service->status_servis ?? 1);
            $rawStatus = strtolower((string) ($service->status_servis ?? ''));

            $matchStatus = match (strtolower($status)) {
                '', 'semua'                      => true,
                'menunggu'                       => in_array($step, [1, 2], true),
                'dikerjakan'                     => $step === 3,
                'selesai_servis', 'siap_diambil' => $step === 4 && $rawStatus !== 'sudah_diambil',
                'sudah_diambil'                  => $rawStatus === 'sudah_diambil',
                default                          => true,
            };

            if (! $matchStatus) {
                return false;
            }

            if ($search === '') {
                return true;
            }

            $needle = mb_strtolower($search);
            $haystack = mb_strtolower(implode(' ', [
                $service->kode_servis ?? '',
                $service->nama_pelanggan ?? '',
                $service->jenis_sepeda ?? '',
                $service->no_wa ?? '',
            ]));

            return str_contains($haystack, $needle);
        })->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $services = new LengthAwarePaginator(
            $filteredServices->forPage($currentPage, $perPage)->values(),
            $filteredServices->count(),
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        $statusCounts = $counts;

        return view('admin.servis.index', compact(
            'services',
            'status',
            'search',
            'counts',
            'statusCounts'
        ));
    }

    public function show(Service $service)
    {
        if (method_exists($service, 'user')) {
            $service->loadMissing('user');
        }

        $tanggalMasuk = $service->tanggal_antar
            ?? $service->tanggal_servis
            ?? $service->created_at;

        $estimasiRaw = $service->estimasi_date
            ?? $service->estimasi_selesai
            ?? null;

        $service->kode_servis    = $service->kode_servis ?? $service->kode_booking ?? ('SV-' . str_pad((string) $service->id, 4, '0', STR_PAD_LEFT));
        $service->nama_pelanggan = $service->nama_pelanggan ?? $service->user?->name ?? 'Pelanggan';
        $service->jenis_sepeda   = $service->jenis_sepeda ?? $service->tipe_sepeda ?? $service->merk_sepeda ?? '-';
        $service->tanggal_antar  = $this->formatTanggalIndo($tanggalMasuk) ?? '-';
        $service->keluhan_awal   = $service->keluhan_awal ?? $service->keluhan ?? '-';
        $service->estimasi_date  = $estimasiRaw ? Carbon::parse($estimasiRaw)->format('Y-m-d') : '';
        $service->estimasi       = $this->formatTanggalIndo($estimasiRaw) ?? 'Belum ditentukan';
        $service->biaya          = (int) ($service->biaya ?? $service->estimasi_biaya ?? 0);
        $service->catatan        = $service->catatan ?? $service->catatan_admin ?? '';
        $service->step           = $this->resolveStep($service->step ?? $service->status_servis ?? 1);

        return view('admin.servis.show', [
            'servis' => $service,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'step'              => ['nullable', 'integer', 'between:1,4'],
            'status_servis'     => ['nullable', 'string', 'max:50'],
            'estimasi_date'     => ['nullable', 'date'],
            'biaya'             => ['nullable', 'numeric', 'min:0'],
            'estimasi_biaya'    => ['nullable', 'numeric', 'min:0'],
            'catatan'           => ['nullable', 'string', 'max:1000'],
            'status_pembayaran' => ['nullable', 'string', 'max:50'],
        ]);

        $table = $service->getTable();
        $data  = [];

        if (isset($validated['step'])) {
            if (Schema::hasColumn($table, 'step')) {
                $data['step'] = (int) $validated['step'];
            }
            if (Schema::hasColumn($table, 'status_servis')) {
                $data['status_servis'] = $this->mapStepToStatus((int) $validated['step'], $table);
            }
        } elseif (! empty($validated['status_servis']) && Schema::hasColumn($table, 'status_servis')) {
            $data['status_servis'] = $validated['status_servis'];
        }

        if (array_key_exists('estimasi_date', $validated)) {
            if (Schema::hasColumn($table, 'estimasi_date')) {
                $data['estimasi_date'] = $validated['estimasi_date'];
            } elseif (Schema::hasColumn($table, 'estimasi_selesai')) {
                $data['estimasi_selesai'] = $validated['estimasi_date'];
            }
        }

        $biayaInput = $validated['biaya'] ?? $validated['estimasi_biaya'] ?? null;
        if ($biayaInput !== null) {
            if (Schema::hasColumn($table, 'biaya')) {
                $data['biaya'] = (int) $biayaInput;
            } elseif (Schema::hasColumn($table, 'estimasi_biaya')) {
                $data['estimasi_biaya'] = (int) $biayaInput;
            }
        }

        if (array_key_exists('catatan', $validated)) {
            if (Schema::hasColumn($table, 'catatan')) {
                $data['catatan'] = $validated['catatan'];
            } elseif (Schema::hasColumn($table, 'catatan_admin')) {
                $data['catatan_admin'] = $validated['catatan'];
            }
        }

        if (! empty($validated['status_pembayaran']) && Schema::hasColumn($table, 'status_pembayaran')) {
            $data['status_pembayaran'] = $validated['status_pembayaran'];
        }

        $service->update($data);

        return back()->with('success', 'Perubahan servis berhasil disimpan');
    }

    private function resolveStep(mixed $status): int
    {
        if (is_numeric($status)) {
            return max(1, min(4, (int) $status));
        }

        return match (strtolower(trim((string) $status))) {
            '2', 'dicek', 'cek_mekanik', 'cek mekanik', 'pengecekan' => 2,
            '3', 'dikerjakan', 'sedang_dikerjakan', 'sedang dikerjakan', 'dalam pengerjaan', 'proses' => 3,
            '4', 'selesai', 'selesai_servis', 'siap_diambil', 'siap diambil', 'diambil' => 4,
            default => 1,
        };
    }

    private function mapStepToStatus(int $step, string $table): string
    {
        $defaultMap = [
            1 => 'antrean_masuk',
            2 => 'cek_mekanik',
            3 => 'sedang_dikerjakan',
            4 => 'selesai_servis',
        ];

        try {
            $column = DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE 'status_servis'");
            if ($column && str_starts_with(strtolower($column->Type), 'enum(')) {
                preg_match_all("/'([^']+)'/", $column->Type, $matches);
                $allowed = $matches[1] ?? [];
                foreach ($allowed as $option) {
                    if ($this->resolveStep($option) === $step) {
                        return $option;
                    }
                }
            }
        } catch (\Throwable) {
            // Gunakan mapping default jika bukan MySQL ENUM
        }

        return $defaultMap[$step] ?? 'antrean_masuk';
    }

    private function formatTanggalIndo(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $date  = Carbon::parse($value);
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $date->day . ' ' . $bulan[$date->month - 1] . ' ' . $date->year;
    }
}