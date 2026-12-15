<?php

/**
 * Protección CSRF (Cross-Site Request Forgery)
 *
 * SERVIDOR: genera un token por sesión que el CLIENTE debe devolver en cada
 * formulario POST. Si el token no coincide, el SERVIDOR rechaza la petición.
 */

class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    /**
     * Devuelve el token de la sesión actual (lo crea si no existe).
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION[self::SESSION_KEY];
    }

    /**
     * Compara el token recibido del CLIENTE con el de la sesión
     * usando una comparación de tiempo constante.
     */
    public static function verify(?string $token): bool
    {
        $expected = $_SESSION[self::SESSION_KEY] ?? '';
        return is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }
}
