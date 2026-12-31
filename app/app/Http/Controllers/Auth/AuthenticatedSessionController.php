<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login admin.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login, meregenerasi session, lalu mengarahkan pengguna ke
     * halaman yang dituju sebelumnya atau ke dashboard admin.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard', [], false));
    }

    /**
     * Mengakhiri sesi login: logout guard web, invalidasi session, dan
     * regenerasi token CSRF sebelum kembali ke halaman login.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari panel admin.');
    }
}
