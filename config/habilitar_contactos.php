<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../includes/acceso_contactos.php';

if (!is_readable(rutaConfiguracion())) {
    fwrite(STDERR, "Configura primero el archivo local conexion.ini.\n");
    exit(1);
}

// La contraseña se entrega una sola vez en la consola. Solo se guarda su hash.
$clave = bin2hex(random_bytes(16));
$hash = password_hash($clave, PASSWORD_DEFAULT);
$ruta = rutaClaveContactos();
if (@file_put_contents($ruta, $hash . PHP_EOL, LOCK_EX) === false) {
    fwrite(STDERR, "No se pudo guardar la credencial en la carpeta privada.\n");
    exit(1);
}

echo "Contraseña del personal para Mensajes de contacto: $clave\n";
