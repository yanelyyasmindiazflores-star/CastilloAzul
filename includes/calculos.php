<?php
declare(strict_types=1);

function decimal(float $valor, int $decimales = 2): string
{
    return number_format($valor, $decimales, '.', '');
}

function cotizarVisita(array $datos): array
{
    // Tarifas por adulto y por niño/estudiante, en Bs.
    $tarifas = [
        'basico' => [10, 5],
        'arquitectonico' => [15, 8],
        'completo' => [22, 12],
    ];
    [$tarifaAdulto, $tarifaEstudiante] = $tarifas[$datos['recorrido']];
    $adultos = $datos['adultos'] * $tarifaAdulto;
    $estudiantes = $datos['estudiantes'] * $tarifaEstudiante;
    $visitantes = $datos['adultos'] + $datos['estudiantes'];
    $transporte = match ($datos['transporte']) {
        'compartido' => 8 * $visitantes,
        'privado' => 60 * (int) ceil($visitantes / 4),
        default => 0,
    };
    $guia = $datos['guia'] === 'si' ? 40 * (int) ceil($visitantes / 10) : 0;
    $porcentaje = $visitantes >= 6 ? 10 : 0;
    $subtotal = $adultos + $estudiantes + $transporte + $guia;
    // Con tarifas enteras en Bs., el descuento exacto en centavos es subtotal × porcentaje.
    $descuentoCentavos = $subtotal * $porcentaje;

    return [
        'subtotal_adultos' => decimal($adultos),
        'subtotal_estudiantes' => decimal($estudiantes),
        'total_visitantes' => $visitantes,
        'costo_transporte' => decimal($transporte),
        'costo_guia' => decimal($guia),
        'descuento_porcentaje' => $porcentaje,
        'importe_descuento' => decimal($descuentoCentavos / 100),
        'total_final' => decimal(($subtotal * 100 - $descuentoCentavos) / 100),
    ];
}

function calcularItinerario(array $datos): array
{
    // Kilómetros hasta el Castillo Azul, sin retorno al punto de partida.
    $partidas = ['plaza' => 0.65, 'central' => 0.90, 'campesino' => 2.20, 'exterminal' => 1.55];
    // Kilómetros adicionales y minutos de permanencia por circuito.
    $circuitos = ['corto' => [0.35, 20], 'intermedio' => [0.90, 40], 'completo' => [1.60, 65]];
    // Velocidad media (km/h), rendimiento (km/L) y tarifa (Bs./km).
    // Cero en rendimiento indica que no se atribuye consumo individual.
    $medios = [
        'pie' => [4, 0, 0],
        'particular' => [22, 12, 0.75],
        'publico' => [15, 0, 1.00],
        'taxi' => [20, 10, 3.00],
    ];
    [$distanciaCircuito, $minutosCircuito] = $circuitos[$datos['circuito']];
    [$velocidad, $rendimiento, $tarifa] = $medios[$datos['medio']];
    $distancia = $partidas[$datos['partida']] + $distanciaCircuito + 0.15 * $datos['paradas'];
    $desplazamiento = $distancia / $velocidad * 60;
    $permanencia = $minutosCircuito + 5 * $datos['paradas'];

    return [
        'distancia_total' => decimal($distancia),
        'tiempo_desplazamiento' => decimal($desplazamiento),
        'tiempo_permanencia' => $permanencia,
        'tiempo_total' => decimal($desplazamiento + $permanencia),
        'consumo_combustible' => decimal($rendimiento > 0 ? $distancia / $rendimiento : 0, 3),
        'costo_traslado' => decimal($distancia * $tarifa),
    ];
}

function evaluarExperiencia(array $datos): array
{
    $retencion = ['local' => 75, 'nacional' => 65, 'extranjero' => 55];
    $porcentaje = $retencion[$datos['perfil']];
    // Trabajar con el índice en centésimas mantiene exactos los límites.
    $indice = $datos['conservacion'] * 40 + $datos['atencion'] * 30 + $datos['autenticidad'] * 30;
    $categoria = match (true) {
        $indice < 250 => 'Deficiente',
        $indice <= 370 => 'Aceptable',
        $indice <= 450 => 'Muy bueno',
        default => 'Destacado',
    };

    return [
        'indice_experiencia' => decimal($indice / 100),
        'categoria' => $categoria,
        'factor_retencion' => decimal($porcentaje / 100),
        'aporte_economico' => decimal((float) $datos['gasto'] * $porcentaje / 100),
    ];
}
