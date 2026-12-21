<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/vista.php';
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/acceso_contactos.php';

$catalogo = require __DIR__ . '/includes/catalogo.php';
$catalogo['contactos'] = [
    'tabla' => 'contactos',
    'campos' => [
        'nombre' => ['Nombre completo'],
        'correo' => ['Correo electrónico'],
        'telefono' => ['Teléfono'],
        'motivo' => ['Motivo'],
        'tipo_visitante' => ['Tipo de visitante'],
        'mensaje' => ['Mensaje'],
    ],
    'resultados' => [],
];
$tipo = $_GET['tipo'] ?? 'cotizaciones';
if (!is_string($tipo) || !isset($catalogo[$tipo])) {
    $tipo = 'cotizaciones';
}

$modulo = $catalogo[$tipo];
$pestanas = [
    'cotizaciones' => 'Cotizaciones', 'itinerarios' => 'Itinerarios',
    'evaluaciones' => 'Evaluaciones', 'contactos' => 'Mensajes de contacto',
];
$esContacto = $tipo === 'contactos';
$autorizado = true;
if ($esContacto) {
    [$autorizado, $configurado, $token, $errorAcceso] = autorizarConsultaContactos();
}
header('Cache-Control: no-store');
$titulos = ['id' => 'Nº'];
foreach ($modulo['campos'] as $nombre => $campo) {
    $titulos[$nombre] = $campo[0];
}
$titulos += $modulo['resultados'] + ['created_at' => 'Fecha y hora de registro (Tarija)'];

$error = false;
if ($autorizado) {
    try {
        $db = conectar();
        $columnas = implode(', ', array_keys($titulos));
        // Solo se consultan tablas fijas del catálogo. Contactos exige sesión autorizada.
        $registros = $db->query("SELECT $columnas FROM {$modulo['tabla']} ORDER BY id DESC");
    } catch (RuntimeException $excepcion) {
        error_log('Castillo Azul: no se pudo consultar ' . $modulo['tabla'] . '.');
        $error = true;
        http_response_code(503);
    }
}

abrirPagina('Consultar registros');
?>
    <?php if ($esContacto): ?>
      <p class="intro">Mensajes enviados al equipo de la guía. Acceso exclusivo para personal autorizado.</p>
    <?php else: ?>
      <p class="intro">Historial de la demostración académica. Ingresa únicamente datos ficticios en los formularios.</p>
    <?php endif; ?>
    <nav class="acciones con-espacio" aria-label="Tipos de registros">
      <?php foreach ($pestanas as $clave => $texto): ?>
        <a class="boton<?= $clave === $tipo ? '' : ' boton-secundario' ?>" href="consultas.php?tipo=<?= escapar($clave) ?>"<?= $clave === $tipo ? ' aria-current="page"' : '' ?>><?= escapar($texto) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php if ($esContacto && $errorAcceso !== ''): ?>
      <p class="aviso aviso-error con-espacio" role="alert"><?= escapar($errorAcceso) ?></p>
    <?php endif; ?>
    <?php if ($esContacto && $autorizado): ?>
      <form class="acciones con-espacio" method="post" action="consultas.php?tipo=contactos">
        <input type="hidden" name="token" value="<?= escapar($token) ?>">
        <button class="boton boton-secundario" type="submit" name="accion" value="salir">Cerrar sesión del personal</button>
      </form>
    <?php endif; ?>
    <?php if (!$autorizado): ?>
      <?php if ($configurado): ?>
        <form class="formulario panel con-espacio" method="post" action="consultas.php?tipo=contactos">
          <input type="hidden" name="token" value="<?= escapar($token) ?>">
          <div class="campo intro">
            <label for="clave-personal">Contraseña del personal</label>
            <input id="clave-personal" name="clave" type="password" autocomplete="current-password" maxlength="72" required>
          </div>
          <div class="acciones"><button class="boton" type="submit" name="accion" value="entrar">Iniciar sesión</button></div>
        </form>
      <?php else: ?>
        <p class="aviso con-espacio">El acceso del personal todavía no está habilitado.</p>
      <?php endif; ?>
    <?php elseif ($error): ?>
      <p class="aviso aviso-error con-espacio" role="alert">No se pudieron cargar los registros. Intenta de nuevo en unos minutos.</p>
    <?php elseif ($registros->num_rows === 0): ?>
      <p class="aviso con-espacio">Todavía no hay registros en esta sección.</p>
    <?php else: ?>
      <p class="pequeno con-espacio">Desplaza la tabla horizontalmente para ver todas las columnas.</p>
      <div class="tabla-registros" role="region" aria-label="<?= escapar($pestanas[$tipo]) ?>" tabindex="0">
        <table>
          <caption><?= escapar($pestanas[$tipo]) ?></caption>
          <thead><tr>
            <?php foreach ($titulos as $etiqueta): ?>
              <th scope="col"><?= escapar($etiqueta) ?></th>
            <?php endforeach; ?>
          </tr></thead>
          <tbody>
            <?php foreach ($registros as $fila): ?>
              <tr>
                <th scope="row"><?= escapar($fila['id']) ?></th>
                <?php foreach (array_slice(array_keys($titulos), 1) as $columna): ?>
                  <td><?= $columna === 'mensaje'
                      ? nl2br(escapar($fila[$columna]))
                      : valorVisible($modulo, $columna, $fila[$columna] ?? '—') ?></td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
<?php cerrarPagina(); ?>
