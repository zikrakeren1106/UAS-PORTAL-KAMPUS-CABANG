<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai proxy Vercel agar URL aset dan form memakai HTTPS.
        $middleware->trustProxies(at: '*');

        // Tamu yang mencoba mengakses route terproteksi diarahkan ke halaman login.
        $middleware->redirectGuestsTo(fn (): string => route('login'));

        // Pengguna yang sudah login dan membuka halaman login diarahkan ke dashboard admin.
        $middleware->redirectUsersTo(fn (): string => route('admin.dashboard'));

        // Alias middleware khusus admin (mis. manajemen pengguna).
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();