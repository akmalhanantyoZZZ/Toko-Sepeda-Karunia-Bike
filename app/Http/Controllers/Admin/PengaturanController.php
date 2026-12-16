<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = session('admin_pengaturan', [
            'nama_toko' => 'Karunia Bike Purwokerto',
            'no_wa_admin' => '+62 812-2700-4455',
            'alamat_lengkap' => 'Jl. Jenderal Sudirman No. 412, Purwokerto Timur, Jawa Tengah',
            'jam_buka' => 'Buka setiap hari 08.00–20.00 WIB',
            'wa_otomatis' => true,
            'emails' => [
                'admin@karuniabike.id',
                'hendra.karunia@gmail.com',
            ],
        ]);

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => ['required', 'string', 'max:150'],
            'no_wa_admin' => ['required', 'string', 'max:40'],
            'alamat_lengkap' => ['required', 'string', 'max:300'],
            'jam_buka' => ['required', 'string', 'max:120'],
            'emails' => ['nullable', 'array'],
            'emails.*' => ['nullable', 'email', 'max:150'],
            'email_baru' => ['nullable', 'email', 'max:150'],
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'no_wa_admin.required' => 'Nomor WhatsApp admin wajib diisi.',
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

        session()->put('admin_pengaturan', [
            'nama_toko' => trim($validated['nama_toko']),
            'no_wa_admin' => trim($validated['no_wa_admin']),
            'alamat_lengkap' => trim($validated['alamat_lengkap']),
            'jam_buka' => trim($validated['jam_buka']),
            'wa_otomatis' => true,
            'emails' => $emails,
        ]);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}