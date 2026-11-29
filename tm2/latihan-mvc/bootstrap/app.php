<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    /*
    ->withRouting(web, commands, health) menentukan file route yang dipakai: routes/web.php untuk route halaman web,
    routes/console.php untuk perintah artisan buatan sendiri, dan
    endpoint /up untuk mengecek aplikasi sehat.
    */
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    /*
    ->withMiddleware(function ... { // }) adalah tempat mengatur middleware. Isinya masih kosong (//),
    jadi Laravel memakai middleware bawaannya.
    */
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    /*
    ->withExceptions(function ... { ... }) mengatur aturan penanganan error: kalau URL diawali api/ atau client meminta JSON (expectsJson()), error ditampilkan sebagai JSON.
    Selain itu, error ditampilkan sebagai halaman HTML.
    */
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
