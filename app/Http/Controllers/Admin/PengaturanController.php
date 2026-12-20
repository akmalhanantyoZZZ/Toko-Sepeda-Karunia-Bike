<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = StoreSetting::aktif();

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => ['required', 'string', 'max:150'],
            'no_wa_admin' => ['required', 'string', 'max:40', 'regex:/^(\+?62|0)[\s.-]*8(?:[\s.-]*\d){7,12}$/'],
            'alamat_lengkap' => ['required', 'string', 'max:300'],
            'jam_buka' => ['required', 'string', 'max:120'],
            'emails' => ['nullable', 'array'],
            'emails.*' => ['nullable', 'email', 'max:150'],
            'email_baru' => ['nullable', 'email', 'max:150'],
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'no_wa_admin.required' => 'Nomor WhatsApp admin wajib diisi.',
            'no_wa_admin.regex' => 'Nomor WhatsApp admin harus diawali 08 atau +62 8, contoh 0812-3456-7890.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
            'jam_buka.required' => 'Jam buka wajib diisi.',
            'emails.*.email' => 'Format salah satu email admin tidak valid.',
            'email_baru.email' => 'Format email baru tidak valid.',
        ]);

        $emails = collect($validated['emails'] ?? [])
            ->map(fn ($email) => trim((string) $email))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $emailBaru = trim((string) ($validated['email_baru'] ?? ''));
        if ($emailBaru !== '' && ! in_array($emailBaru, $emails, true)) {
            $emails[] = $emailBaru;
        }

        if (empty($emails)) {
            $emails = ['admin@karuniabike.id'];
        }

        StoreSetting::aktif()->fill([
            'nama_toko' => trim($validated['nama_toko']),
            'no_wa_admin' => trim($validated['no_wa_admin']),
            'alamat_lengkap' => trim($validated['alamat_lengkap']),
            'jam_buka' => trim($validated['jam_buka']),
            'emails' => $emails,
        ])->save();

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
