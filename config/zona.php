<?php

return [
    // Cada zona pone su propio valor en el .env: "Estados Unidos/México", "Europa" o "VPN"
    'nombre' => env('ZONA', 'Sin zona'),

    // Cabecera que manda Cloudflare con el país del visitante
    'cabecera_pais' => env('ZONA_CABECERA_PAIS', 'CF-IPCountry'),

    // Secreto base32 del MFA (se genera con: php artisan mfa:secreto)
    'totp_secreto' => env('LOGIN_TOTP_SECRET', ''),
];
