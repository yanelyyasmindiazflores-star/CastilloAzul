<?php
declare(strict_types=1);

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/vista.php';

$motivos = ['Consulta sobre la guía', 'Comentario o corrección', 'Información para una visita'];
$tiposVisitante = ['Estudiante', 'Público general'];
$valores = array_fill_keys(['nombre', 'correo', 'telefono', 'motivo', 'tipo_visitante', 'mensaje'], '');
$errores = [];
iniciarSesionCastillo();
$token = tokenFormulario('contacto');
$guardado = $_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_SESSION['contacto_guardado']);
unset($_SESSION['contacto_guardado']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valores as $campo => $valor) {
        $entrada = $_POST[$campo] ?? '';
        if (!is_string($entrada)) {
            $errores[$campo] = 'Se recibió un valor inválido.';
            continue;
        }
        $valores[$campo] = trim(str_replace(["\r\n", "\r"], "\n", $entrada));
    }

    if (!tokenValido($token)) {
        $errores['token'] = 'El formulario venció o ya se envió. Revisa tus datos e inténtalo de nuevo.';
        http_response_code(403);
    }
    if (!preg_match('/\A[^\p{C}]{2,100}\z/u', $valores['nombre'])) {
        $errores['nombre'] = 'Escribe un nombre de 2 a 100 caracteres.';
    }
    if (strlen($valores['correo']) > 150 || !filter_var($valores['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Escribe un correo válido de hasta 150 caracteres.';
    }
    $telefono = $valores['telefono'];
    $digitos = strlen(preg_replace('/\D/', '', $telefono));
    if ($telefono !== '' && (!preg_match('/\A\+?[0-9 ().-]{1,30}\z/', $telefono) || $digitos < 7 || $digitos > 15)) {
        $errores['telefono'] = 'Escribe un teléfono válido de 7 a 15 dígitos o déjalo vacío.';
    }
    if (!in_array($valores['motivo'], $motivos, true)) {
        $errores['motivo'] = 'Selecciona uno de los motivos del formulario.';
    }
    if (!in_array($valores['tipo_visitante'], $tiposVisitante, true)) {
        $errores['tipo_visitante'] = 'Selecciona un tipo de visitante.';
    }
    if (!preg_match('/\A[^\x00-\x08\x0B-\x1F\x7F]{10,1000}\z/u', $valores['mensaje'])) {
        $errores['mensaje'] = 'Escribe un mensaje de 10 a 1000 caracteres.';
    }

    if (!$errores) {
        try {
            $db = conectar();
            $insertar = $db->prepare(
                'INSERT INTO contactos (nombre, correo, telefono, motivo, tipo_visitante, mensaje)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insertar->execute([
                $valores['nombre'], $valores['correo'], $telefono === '' ? null : $telefono,
                $valores['motivo'], $valores['tipo_visitante'], $valores['mensaje'],
            ]);
            $_SESSION['contacto_guardado'] = true;
            unset($_SESSION['tokens']['contacto']);
            session_write_close();
            header('Location: contacto.php#mensaje-titulo', true, 303);
            exit;
        } catch (RuntimeException $excepcion) {
            error_log('Castillo Azul: no se pudo guardar el mensaje de contacto.');
            $errores['conexion'] = 'No se pudo guardar tu mensaje. Intenta de nuevo en unos minutos.';
            http_response_code(503);
        }
    } elseif (!isset($errores['token'])) {
        http_response_code(422);
    }
}
session_write_close();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Canales oficiales del Centro Cultural Castillo Azul y créditos del proyecto universitario.">
  <title>Contacto y créditos | Castillo Azul de Tarija</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" type="image/svg+xml" href="img/favicon.svg">
  <script src="js/contacto.js" defer></script>
</head>
<body>
  <a class="salto" href="#contenido">Saltar al contenido</a>
  <header class="cabecera">
    <div class="contenedor navegacion">
      <a class="marca" href="index.html"><span class="emblema" aria-hidden="true"><span></span></span><span class="marca-texto"><strong>Castillo Azul</strong><small>Tarija · Bolivia</small></span></a>
      <nav class="menu-escritorio" aria-label="Navegación principal"><ul class="menu">
        <li><a href="index.html">Inicio</a></li>
        <li><a href="historia.html">Historia</a></li>
        <li><a href="atractivos.html">Recorrido</a></li>
        <li><a href="galeria.html">Galería</a></li>
        <li><a href="como-llegar.html">Cómo llegar</a></li>
        <li><a href="gastronomia-servicios.html">Cafetería y servicios</a></li>
        <li><a href="contacto.php" aria-current="page">Contacto</a></li>
        <li><a href="index.html#planifica">Planifica tu visita</a></li>
      </ul></nav>
      <details class="menu-movil"><summary>Menú</summary><nav aria-label="Navegación principal"><ul class="menu">
        <li><a href="index.html">Inicio</a></li><li><a href="historia.html">Historia</a></li><li><a href="atractivos.html">Recorrido</a></li><li><a href="galeria.html">Galería</a></li><li><a href="como-llegar.html">Cómo llegar</a></li><li><a href="gastronomia-servicios.html">Cafetería y servicios</a></li><li><a href="contacto.php" aria-current="page">Contacto</a></li>
        <li><a href="index.html#planifica">Planifica tu visita</a></li>
      </ul></nav></details>
    </div>
  </header>

  <main id="contenido">
    <header class="encabezado-pagina banner-contacto">
      <img class="banner-foto" src="img/placas-y-entrada.webp" width="840" height="1120" alt="Placas de encuentros culturales junto a la entrada del Castillo Azul">
      <div class="contenedor banner-texto">
        <p class="ceja">06 / Proyecto y consultas</p><h1>Contacto y créditos</h1><p class="banner-resumen">Encuentra los canales del Centro Cultural o prepara un mensaje sobre esta guía estudiantil.</p>
        <div class="acciones"><a class="boton boton-dorado" href="#canales">Canales del castillo <span aria-hidden="true">↓</span></a><a class="boton boton-claro" href="#creditos">Ver créditos</a></div>
    </div></header>

    <section class="seccion contenedor dos-columnas" aria-labelledby="mensaje-titulo">
      <div class="panel">
        <h2 id="mensaje-titulo">Escribe un mensaje</h2>
        <p class="pequeno" id="ayuda-envio">Tu mensaje se guardará para el equipo responsable de la guía. Solo el personal autorizado puede consultarlo.</p>
        <?php if ($guardado): ?>
          <p class="aviso con-espacio" role="status">Gracias. Tu mensaje se guardó correctamente.</p>
        <?php endif; ?>
        <?php if ($errores): ?>
          <div class="aviso aviso-error con-espacio" role="alert">
            <strong>El mensaje no se guardó.</strong>
            <ul>
              <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <form class="formulario con-espacio" id="formulario-contacto" action="contacto.php#mensaje-titulo" method="post" aria-describedby="ayuda-envio">
          <input type="hidden" name="token" value="<?= escapar($token) ?>">
          <p class="pequeno">* Campos obligatorios</p>
          <div class="campos">
            <div class="campo"><label for="nombre">Nombre completo *</label><input id="nombre" name="nombre" type="text" autocomplete="name" minlength="2" maxlength="100" value="<?= escapar($valores['nombre']) ?>" required></div>
            <div class="campo"><label for="correo">Correo electrónico *</label><input id="correo" name="correo" type="email" autocomplete="email" maxlength="150" value="<?= escapar($valores['correo']) ?>" required></div>
            <div class="campo"><label for="telefono">Teléfono (opcional)</label><input id="telefono" name="telefono" type="tel" autocomplete="tel" maxlength="30" placeholder="Ej.: +591 70000000" value="<?= escapar($valores['telefono']) ?>"></div>
            <div class="campo"><label for="motivo">Motivo *</label><select id="motivo" name="motivo" required>
              <option value="">Selecciona un motivo</option>
              <?php foreach ($motivos as $motivo): ?>
                <option value="<?= escapar($motivo) ?>"<?= $valores['motivo'] === $motivo ? ' selected' : '' ?>><?= escapar($motivo) ?></option>
              <?php endforeach; ?>
            </select></div>
          </div>
          <fieldset>
            <legend>Tipo de visitante *</legend>
            <div class="opciones">
              <?php foreach (array_combine(['estudiante', 'general'], $tiposVisitante) as $id => $tipo): ?>
                <div class="opcion"><input id="<?= escapar($id) ?>" type="radio" name="tipo_visitante" value="<?= escapar($tipo) ?>"<?= $valores['tipo_visitante'] === $tipo ? ' checked' : '' ?> required><label for="<?= escapar($id) ?>"><?= escapar($tipo) ?></label></div>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="campo"><label for="mensaje">Mensaje *</label><textarea id="mensaje" name="mensaje" rows="5" minlength="10" maxlength="1000" required><?= escapar($valores['mensaje']) ?></textarea></div>
          <div class="acciones"><button class="boton" type="submit">Enviar mensaje <span aria-hidden="true">↗</span></button></div>
        </form>
      </div>
      <aside class="panel" id="canales" aria-labelledby="canales-titulo">
        <p class="ceja">Para reservas y horarios</p><h2 id="canales-titulo">Centro Cultural Castillo Azul</h2>
        <p>Escribe directamente al Centro Cultural para confirmar turnos, coordinar una visita en grupo o consultar por el acceso.</p>
        <ul class="lista-aire con-espacio">
          <li><a href="https://www.facebook.com/profile.php?id=100054584883326">Centro Cultural en Facebook</a></li>
          <li><a href="https://www.instagram.com/centroculturalcastilloazul/">Centro Cultural en Instagram</a></li>
          <li><a href="https://tarijaturismo.com/contacto/">Formulario oficial de Turismo de Tarija</a></li>
        </ul>
        <figure class="foto-marco con-espacio"><img class="arriba" src="img/placas-y-entrada.webp" width="840" height="1120" loading="lazy" alt="Placas de encuentros culturales junto a la reja de entrada"><figcaption>Ingreso por la calle Bolívar, entre Junín y O’Connor.</figcaption></figure>
      </aside>
    </section>

    <section class="seccion seccion-suave" id="creditos" aria-labelledby="creditos-titulo"><div class="contenedor dos-columnas-mitad">
      <div class="intro"><p class="ceja">Proyecto académico</p><h2 id="creditos-titulo">Créditos del sitio</h2><p>Universidad Privada Domingo Savio · Programación Web II</p><p>Docente: Ing. Rafael Eduardo Molina Gamarra.</p><p>Fotografías: registro de la visita de campo. Consulta las <a href="historia.html#fuentes">fuentes de información</a> de la guía.</p></div>
      <article class="panel"><h3>Integrantes del grupo</h3>
        <p>Grupo: Los Cafeteros.</p>
        <ol class="lista-aire con-espacio">
          <li>Yanely Yasmin Diaz Flores</li>
          <li>Alvaro Ovidio Sulca Vaca</li>
        </ol>
      </article>
    </div></section>
  </main>

  <footer class="pie"><div class="contenedor">
    <div class="pie-superior"><a class="marca" href="index.html"><span class="escudo" aria-hidden="true">✦</span><span class="marca-texto"><strong>Castillo Azul</strong><small>Tarija · Bolivia</small></span></a><div class="pie-links"><a href="como-llegar.html">Planear la visita</a><a href="historia.html#fuentes">Fuentes</a><a href="contacto.php#creditos">Créditos</a></div></div>
    <p class="pie-inferior">Guía cultural estudiantil · Programación Web II · UPDS</p>
  </div></footer>
</body>
</html>
