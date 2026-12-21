<?php
declare(strict_types=1);

require_once __DIR__ . '/vista.php';
require_once __DIR__ . '/calculos.php';
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../config/conexion.php';

function validarCampo(string $valor, string $tipo, array|int|null $limite, string $hoy): bool
{
    return match ($tipo) {
        'text' => preg_match('/\A[^\p{C}]{2,100}\z/u', $valor) === 1,
        'email' => strlen($valor) <= 150 && filter_var($valor, FILTER_VALIDATE_EMAIL) !== false,
        'date' => preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $valor) === 1
            && checkdate((int) substr($valor, 5, 2), (int) substr($valor, 8, 2), (int) substr($valor, 0, 4))
            && $valor >= $hoy,
        'select' => array_key_exists($valor, $limite),
        'entero' => preg_match('/\A[0-9]{1,3}\z/', $valor) === 1 && (int) $valor <= $limite,
        'importe' => preg_match('/\A[0-9]{1,6}(?:[.,][0-9]{1,2})?\z/', $valor) === 1
            && (float) str_replace(',', '.', $valor) <= $limite,
    };
}

function mostrarFormulario(string $seccion, callable $calcular): void
{
    $catalogo = require __DIR__ . '/catalogo.php';
    $modulo = $catalogo[$seccion];
    date_default_timezone_set('America/La_Paz');
    $hoy = date('Y-m-d');
    iniciarSesionCastillo();
    $token = tokenFormulario($seccion);
    $errores = [];
    $valores = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!tokenValido($token)) {
            $errores['token'] = 'El formulario venció o ya se envió. Revisa los datos e inténtalo otra vez.';
            http_response_code(403);
        }

        $datos = [];
        foreach ($modulo['campos'] as $nombre => $campo) {
            [$etiqueta, $tipo] = $campo;
            $entrada = $_POST[$nombre] ?? '';
            $valor = is_string($entrada) ? trim($entrada) : '';
            $valores[$nombre] = $valor;
            if (!validarCampo($valor, $tipo, $campo[2] ?? null, $hoy)) {
                $errores[$nombre] = 'Revisa el valor de «' . $etiqueta . '».';
                continue;
            }
            $datos[$nombre] = match ($tipo) {
                'entero' => (int) $valor,
                'importe' => decimal((float) str_replace(',', '.', $valor)),
                default => $valor,
            };
        }
        if ($seccion === 'cotizaciones' && isset($datos['adultos'], $datos['estudiantes'])) {
            $grupo = $datos['adultos'] + $datos['estudiantes'];
            if ($grupo < 1 || $grupo > 100) {
                $errores['grupo'] = 'El grupo debe tener entre 1 y 100 visitantes en total.';
            }
        }

        if (!$errores) {
            $resultados = $calcular($datos);
            $registro = $datos + $resultados;
            try {
                $db = conectar();
                // Tabla y columnas son identificadores fijos de la aplicación.
                $columnas = implode(', ', array_keys($registro));
                $marcadores = implode(', ', array_fill(0, count($registro), '?'));
                $insertar = $db->prepare("INSERT INTO {$modulo['tabla']} ($columnas) VALUES ($marcadores)");
                $insertar->execute(array_values($registro));
                $_SESSION['comprobantes'][$seccion] = ['id' => $insertar->insert_id] + $registro;
                // Evita reenviar el mismo POST incluso si se pulsa dos veces.
                unset($_SESSION['tokens'][$seccion]);
                session_write_close();
                header('Location: ' . $modulo['pagina'] . '?guardado=1#comprobante', true, 303);
                return;
            } catch (RuntimeException $excepcion) {
                error_log('Castillo Azul: no se pudo guardar en ' . $modulo['tabla'] . '.');
                $errores['conexion'] = 'No se pudo guardar el registro. Intenta de nuevo en unos minutos.';
                http_response_code(503);
            }
        } elseif (http_response_code() !== 403) {
            http_response_code(422);
        }
    }

    $comprobante = $_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['guardado'] ?? '') === '1'
        ? ($_SESSION['comprobantes'][$seccion] ?? null)
        : null;
    session_write_close();

    abrirPagina($modulo['titulo']);
    ?>
    <p class="intro"><?= escapar($modulo['descripcion']) ?></p>
    <?php if ($comprobante): ?>
      <section class="panel con-espacio comprobante" id="comprobante" aria-labelledby="comprobante-titulo">
        <h2 id="comprobante-titulo">Registro guardado · Nº <?= escapar($comprobante['id']) ?></h2>
        <dl>
          <?php foreach ($modulo['campos'] as $nombre => $campo): ?>
            <dt><?= escapar($campo[0]) ?></dt><dd><?= valorVisible($modulo, $nombre, $comprobante[$nombre]) ?></dd>
          <?php endforeach; ?>
          <?php foreach ($modulo['resultados'] as $nombre => $etiqueta): ?>
            <dt><?= escapar($etiqueta) ?></dt><dd><?= valorVisible($modulo, $nombre, $comprobante[$nombre]) ?></dd>
          <?php endforeach; ?>
        </dl>
        <?php if ($seccion === 'cotizaciones'): ?>
          <p>Este comprobante es una estimación académica y no confirma una reserva.</p>
        <?php endif; ?>
        <div class="acciones con-espacio">
          <a class="boton" href="consultas.php?tipo=<?= escapar($seccion) ?>">Consultar registros</a>
          <a class="enlace" href="<?= escapar($modulo['pagina']) ?>">Hacer otro cálculo</a>
        </div>
      </section>
    <?php endif; ?>

    <form class="formulario panel con-espacio" method="post" action="<?= escapar($modulo['pagina']) ?>" aria-describedby="nota-formulario">
      <input type="hidden" name="token" value="<?= escapar($token) ?>">
      <p id="nota-formulario">Todos los campos son obligatorios. Usa datos ficticios para esta demostración.</p>
      <?php if ($errores): ?>
        <div class="aviso aviso-error" role="alert">
          <strong>El registro no se guardó.</strong>
          <ul>
            <?php foreach ($errores as $mensaje): ?>
              <li><?= escapar($mensaje) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <div class="campos">
        <?php foreach ($modulo['campos'] as $nombre => $campo): ?>
          <?php
          [$etiqueta, $tipo] = $campo;
          $valor = $valores[$nombre] ?? '';
          // Atributos HTML complementarios; la validación decisiva está arriba.
          $atributos = match ($tipo) {
              'text' => 'type="text" autocomplete="off" minlength="2" maxlength="100"',
              'email' => 'type="email" autocomplete="off" maxlength="150"',
              'date' => 'type="date" min="' . escapar($hoy) . '" max="9999-12-31"',
              'entero' => 'type="number" step="1" min="0" max="' . escapar($campo[2]) . '"',
              'importe' => 'type="number" step="0.01" min="0" max="' . escapar($campo[2]) . '"',
              default => '',
          };
          $invalido = isset($errores[$nombre]) ? ' aria-invalid="true"' : '';
          ?>
          <div class="campo">
            <label for="<?= escapar($nombre) ?>"><?= escapar($etiqueta) ?></label>
            <?php if ($tipo === 'select'): ?>
              <select id="<?= escapar($nombre) ?>" name="<?= escapar($nombre) ?>" required<?= $invalido ?>>
                <option value="">Selecciona una opción</option>
                <?php foreach ($campo[2] as $opcion => $texto): ?>
                  <option value="<?= escapar($opcion) ?>"<?= (string) $opcion === $valor ? ' selected' : '' ?>><?= escapar($texto) ?></option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <input id="<?= escapar($nombre) ?>" name="<?= escapar($nombre) ?>" <?= $atributos ?> value="<?= escapar($valor) ?>" required<?= $invalido ?>>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="acciones"><button class="boton" type="submit"><?= escapar($modulo['boton']) ?> y guardar</button></div>
    </form>
    <?php
    cerrarPagina();
}
