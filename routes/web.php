<?php

use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! session('logueado')) {
        return redirect('/login');
    }

    return view('welcome');
});

Route::get('/login', function () {
    if (session('logueado')) {
        return redirect('/');
    }

    return view('login');
});

// Paso 1: usuario y contraseña
Route::post('/login', function (Request $request) {
    $usuario = (string) $request->input('usuario');
    $password = (string) $request->input('password');
    $hash = (string) env('LOGIN_PASS_HASH', '');

    if ($usuario === env('LOGIN_USER') && $hash !== '' && Hash::check($password, $hash)) {
        $request->session()->regenerate();

        // Si hay secreto MFA configurado, falta el paso 2
        if (config('zona.totp_secreto') !== '') {
            $request->session()->put('mfa_pendiente', true);

            return redirect('/mfa');
        }

        $request->session()->put('logueado', true);

        return redirect('/');
    }

    return back()->withInput(['usuario' => $usuario])->with('error', 'Usuario o contraseña incorrectos');
});

// Paso 2: código del autenticador (MFA)
Route::get('/mfa', function () {
    if (! session('mfa_pendiente')) {
        return redirect(session('logueado') ? '/' : '/login');
    }

    return view('mfa');
});

Route::post('/mfa', function (Request $request) {
    if (! session('mfa_pendiente')) {
        return redirect('/login');
    }

    if (Totp::verificar(config('zona.totp_secreto'), (string) $request->input('codigo'))) {
        $request->session()->forget(['mfa_pendiente', 'mfa_intentos']);
        $request->session()->regenerate();
        $request->session()->put('logueado', true);

        return redirect('/');
    }

    // Máximo 5 códigos incorrectos; después hay que volver a poner usuario y contraseña
    $intentos = $request->session()->increment('mfa_intentos');
    if ($intentos >= 5) {
        $request->session()->invalidate();

        return redirect('/login')->with('error', 'Demasiados intentos. Vuelve a iniciar sesión.');
    }

    return back()->with('error', 'Código incorrecto');
});

Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
});
