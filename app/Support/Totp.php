<?php

namespace App\Support;

/**
 * Códigos de un solo uso (TOTP, RFC 6238) compatibles con
 * Google Authenticator, Microsoft Authenticator, Authy, etc.
 */
class Totp
{
    private const ALFABETO = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function generarSecreto(int $bytes = 20): string
    {
        return self::base32Encode(random_bytes($bytes));
    }

    public static function codigo(string $secreto, ?int $momento = null, int $periodo = 30): string
    {
        $contador = intdiv($momento ?? time(), $periodo);
        $hash = hash_hmac('sha1', pack('J', $contador), self::base32Decode($secreto), true);
        $offset = ord($hash[19]) & 0x0F;
        $numero = ((ord($hash[$offset]) & 0x7F) << 24)
            | (ord($hash[$offset + 1]) << 16)
            | (ord($hash[$offset + 2]) << 8)
            | ord($hash[$offset + 3]);

        return str_pad((string) ($numero % 1_000_000), 6, '0', STR_PAD_LEFT);
    }

    /** Acepta el código actual y uno antes/después por si el reloj está desfasado. */
    public static function verificar(string $secreto, string $codigo, int $ventana = 1): bool
    {
        $codigo = preg_replace('/\s+/', '', $codigo);
        if (! preg_match('/^\d{6}$/', $codigo)) {
            return false;
        }

        for ($i = -$ventana; $i <= $ventana; $i++) {
            if (hash_equals(self::codigo($secreto, time() + ($i * 30)), $codigo)) {
                return true;
            }
        }

        return false;
    }

    public static function uri(string $secreto, string $cuenta, string $emisor): string
    {
        return sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&digits=6&period=30',
            rawurlencode($emisor), rawurlencode($cuenta), $secreto, rawurlencode($emisor)
        );
    }

    private static function base32Encode(string $datos): string
    {
        $bits = '';
        foreach (str_split($datos) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }
        $salida = '';
        foreach (str_split($bits, 5) as $trozo) {
            $salida .= self::ALFABETO[bindec(str_pad($trozo, 5, '0'))];
        }

        return $salida;
    }

    private static function base32Decode(string $texto): string
    {
        $texto = strtoupper(preg_replace('/[\s=]/', '', $texto));
        $bits = '';
        foreach (str_split($texto) as $c) {
            $pos = strpos(self::ALFABETO, $c);
            if ($pos === false) {
                continue;
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }
        $salida = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $salida .= chr(bindec($byte));
            }
        }

        return $salida;
    }
}
