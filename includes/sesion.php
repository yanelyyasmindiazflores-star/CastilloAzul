<?php
declare(strict_types=1);

function iniciarSesionCastillo(): void
{
    session_name('CASTILLOAZULSESSID');
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
    ]);
}

function tokenFormulario(string $seccion): string
{
    return $_SESSION['tokens'][$seccion] ??= bin2hex(random_bytes(32));
}

function tokenValido(string $token): bool
{
    $enviado = $_POST['token'] ?? '';
    return is_string($enviado) && hash_equals($token, $enviado);
}
