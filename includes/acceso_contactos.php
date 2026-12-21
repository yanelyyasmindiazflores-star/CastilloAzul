<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/sesion.php';

function rutaClaveContactos(): string
{
    return dirname(rutaConfiguracion()) . '/contactos.hash';
}

function autorizarConsultaContactos(): array
{
    iniciarSesionCastillo();
    $token = tokenFormulario('acceso_contactos');
    $ruta = rutaClaveContactos();
    $hash = is_readable($ruta) ? trim((string) @file_get_contents($ruta)) : '';
    $configurado = password_get_info($hash)['algo'] !== null;
    $huella = hash('sha256', $hash);
    $acceso = $_SESSION['acceso_contactos'] ?? [];
    $autorizado = $configurado && ($acceso['vence'] ?? 0) > time()
        && hash_equals($huella, $acceso['huella'] ?? '');
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';
        $clave = $_POST['clave'] ?? '';
        if (!tokenValido($token)) {
            $error = 'La solicitud venció. Intenta de nuevo.';
        } elseif ($accion === 'salir' && $autorizado) {
            unset($_SESSION['acceso_contactos']);
            redirigirConsultaContactos();
        } elseif ($accion === 'entrar' && !$autorizado && $configurado && is_string($clave)
            && strlen($clave) <= 72 && password_verify($clave, $hash)) {
            $_SESSION['acceso_contactos'] = ['huella' => $huella, 'vence' => time() + 900];
            redirigirConsultaContactos();
        } else {
            $error = 'No se pudo iniciar sesión. Revisa la contraseña.';
        }
    }

    if ($autorizado) {
        $_SESSION['acceso_contactos']['vence'] = time() + 900;
    } else {
        unset($_SESSION['acceso_contactos']);
        http_response_code(403);
    }
    session_write_close();
    return [$autorizado, $configurado, $token, $error];
}

function redirigirConsultaContactos(): never
{
    session_regenerate_id(true);
    unset($_SESSION['tokens']['acceso_contactos']);
    session_write_close();
    header('Location: consultas.php?tipo=contactos', true, 303);
    exit;
}
