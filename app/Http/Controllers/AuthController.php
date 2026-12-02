<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        $this->storeIntendedRedirect($request);

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        $this->storeIntendedRedirect($request);

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelanggan.dashboard');
    }

    private function storeIntendedRedirect(Request $request): void
    {
        $redirect = $request->query('redirect');
        if (! is_string($redirect) || $redirect === '') {
            return;
        }

        $parsed = parse_url($redirect);
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        $isSafeRelative = str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//');
        $isSameHost = isset($parsed['host']) && in_array($parsed['host'], array_filter([$request->getHost(), $appHost]), true);

        if ($isSafeRelative || $isSameHost) {
            session(['url.intended' => $redirect]);
        }
    }

    private function redirectByRole(): RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('pelanggan.dashboard'));
    }
}