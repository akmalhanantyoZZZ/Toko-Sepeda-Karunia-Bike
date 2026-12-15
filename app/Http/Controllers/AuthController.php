<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        if (!class_exists(\Laravel\Socialite\Facades\Socialite::class) || empty(config('services.google.client_id'))) {
            return back()->with('info', 'Login Google asli belum diatur. Gunakan tombol Simulasi Login Cepat di bawah.');
        }

        return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $portal = session('login_portal', 'customer');

        try {
            $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')->user();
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
            if ($email === 'admin@toko.com') {
                if (!$user) {
                    $user = new User();
                    $user->name = $name;
                    $user->email = $email;
                    $user->password = Hash::make(Str::random(24));
                }
                $user->role = 'admin';
                $user->save();
            }

            if (!$user || $user->role !== 'admin') {
                return redirect()->route('admin.login')->with('access_denied', $email);
            }

            Auth::login($user, true);
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        if (!$user) {
            $user = new User();
            $user->name = $name;
            $user->email = $email;
            $user->role = 'customer';
            $user->password = Hash::make(Str::random(24));
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect('/');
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