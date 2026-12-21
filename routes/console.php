<?php

use App\Support\Totp;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mfa:secreto {cuenta=admin}', function (string $cuenta) {
    $secreto = Totp::generarSecreto();
    $this->info('Pon esto en el .env de TODAS las pages (las 3 zonas):');
    $this->line("LOGIN_TOTP_SECRET={$secreto}");
    $this->newLine();
    $this->info('Agrégalo en Google Authenticator con "Ingresar clave de configuración", o convierte esta URI en QR:');
    $this->line(Totp::uri($secreto, $cuenta, 'infra22170172.online'));
})->purpose('Genera el secreto del MFA (código de 6 dígitos)');
