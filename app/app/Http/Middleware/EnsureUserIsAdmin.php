<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi route khusus admin (mis. manajemen pengguna). Tamu diarahkan ke
 * halaman login, sedangkan pengguna terautentikasi yang bukan admin menerima
 * HTTP 403. Area admin secara umum dilindungi middleware "auth".
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        if (! $user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke manajemen pengguna.');
        }

        return $next($request);
    }
}
