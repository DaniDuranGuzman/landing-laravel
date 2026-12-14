<?php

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

Route::post('/login', function (Request $request) {
    $usuario = (string) $request->input('usuario');
    $password = (string) $request->input('password');
    $hash = (string) env('LOGIN_PASS_HASH', '');

    if ($usuario === env('LOGIN_USER') && $hash !== '' && Hash::check($password, $hash)) {
        $request->session()->regenerate();
        $request->session()->put('logueado', true);

        return redirect('/');
    }

    return back()->withInput(['usuario' => $usuario])->with('error', 'Usuario o contraseña incorrectos');
});

Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
});
