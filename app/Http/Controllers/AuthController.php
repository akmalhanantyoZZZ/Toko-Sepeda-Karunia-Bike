<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showCustomerLogin()
    {
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function redirectToGoogle(Request $request)
    {
        $portal = $request->query('portal', 'customer');
        session(['login_portal' => $portal]);

        if (! class_exists(Socialite::class) || empty(config('services.google.client_id'))) {
            return back()->with('info', 'Login Google asli belum diatur. Gunakan tombol Simulasi Login Cepat di bawah.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $portal = session('login_portal', 'customer');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            $route = $portal === 'admin' ? 'admin.login' : 'login';

            return redirect()->route($route)->with('error', 'Autentikasi Google gagal atau dibatalkan.');
        }

        return $this->processLogin($request, $googleUser->getEmail(), $googleUser->getName(), $portal);
    }

    public function quickLocalLogin(Request $request)
    {
        abort_unless(app()->environment('local'), 403);

        $email = $request->input('email', 'admin@toko.com');
        $name = $request->input('name', 'Owner Toko');
        $portal = $request->input('portal', 'customer');

        return $this->processLogin($request, $email, $name, $portal);
    }

    private function processLogin(Request $request, string $email, string $name, string $portal)
    {
        $user = User::where('email', $email)->first();

        if ($portal === 'admin') {
            if (! $user || $user->role !== 'admin') {
                return redirect()->route('admin.login')->with('access_denied', $email);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.produk.index'));
        }

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'role' => 'customer',
                'password' => Hash::make(Str::random(24)),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        // Halaman admin yang sempat dibuka sebelum login jangan jadi tujuan pelanggan, karena pasti ditolak.
        $tujuan = (string) $request->session()->pull('url.intended', '/');
        if ($user->role !== 'admin' && Str::is(['/admin', '/admin/*'], (string) parse_url($tujuan, PHP_URL_PATH))) {
            $tujuan = '/';
        }

        return redirect()->to($tujuan);
    }

    public function logout(Request $request)
    {
        $wasAdmin = Auth::user()?->role === 'admin';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasAdmin ? 'admin.login' : 'login');
    }
}
