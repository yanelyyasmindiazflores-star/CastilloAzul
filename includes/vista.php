<?php
declare(strict_types=1);

function escapar(string|int|float $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function abrirPagina(string $titulo): void
{
    $menu = [
        'index.html' => 'Inicio', 'historia.html' => 'Historia', 'atractivos.html' => 'Recorrido',
        'galeria.html' => 'Galería', 'como-llegar.html' => 'Cómo llegar',
        'gastronomia-servicios.html' => 'Cafetería y servicios', 'contacto.php' => 'Contacto',
        'index.html#planifica' => 'Planifica tu visita',
    ];
    ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> | Castillo Azul de Tarija</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" type="image/svg+xml" href="img/favicon.svg">
</head>
<body>
  <a class="salto" href="#contenido">Saltar al contenido</a>
  <header class="cabecera">
    <div class="contenedor navegacion">
      <a class="marca" href="index.html"><span class="emblema" aria-hidden="true"><span></span></span><span class="marca-texto"><strong>Castillo Azul</strong><small>Tarija · Bolivia</small></span></a>
      <nav class="menu-escritorio" aria-label="Navegación principal"><ul class="menu">
        <?php foreach ($menu as $url => $texto): ?>
          <li><a href="<?= escapar($url) ?>"><?= escapar($texto) ?></a></li>
        <?php endforeach; ?>
      </ul></nav>
      <details class="menu-movil"><summary>Menú</summary><nav aria-label="Navegación principal"><ul class="menu">
        <?php foreach ($menu as $url => $texto): ?>
          <li><a href="<?= escapar($url) ?>"><?= escapar($texto) ?></a></li>
        <?php endforeach; ?>
      </ul></nav></details>
    </div>
  </header>
  <main class="contenedor seccion" id="contenido">
    <p class="ceja"><a href="index.html#planifica">Planifica tu visita</a> · Tarija, Bolivia</p>
    <h1 class="titulo-planificacion"><?= escapar($titulo) ?></h1>
    <?php
}

function cerrarPagina(): void
{
    ?>
  </main>
  <footer class="pie"><div class="contenedor">
    <div class="pie-superior"><a class="marca" href="index.html"><span class="escudo" aria-hidden="true">✦</span><span class="marca-texto"><strong>Castillo Azul</strong><small>Tarija · Bolivia</small></span></a><div class="pie-links"><a href="index.html#planifica">Planifica tu visita</a><a href="historia.html#fuentes">Fuentes</a><a href="contacto.php#creditos">Créditos</a></div></div>
    <p class="pie-inferior">Proyecto académico de difusión turística y cultural · Sitio no oficial</p>
  </div></footer>
</body>
</html>
    <?php
}

function valorVisible(array $modulo, string $columna, string|int|float $valor): string
{
    $campo = $modulo['campos'][$columna] ?? [];
    if (($campo[1] ?? '') === 'select') {
        return escapar($campo[2][$valor] ?? $valor);
    }
    return escapar($valor);
}
