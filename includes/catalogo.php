<?php
declare(strict_types=1);

// Las claves coinciden con las columnas fijas de MariaDB.
$siNo = ['si' => 'Sí', 'no' => 'No'];
$calificaciones = array_combine(range(1, 5), range(1, 5));

return [
    'cotizaciones' => [
        'tabla' => 'cotizaciones_visita',
        'pagina' => 'cotizacion_visita.php',
        'titulo' => 'Cotiza una visita guiada',
        'descripcion' => 'Las entradas del recorrido básico toman como referencia Bs. 10 por adulto y Bs. 5 por niño o estudiante. Los suplementos, el transporte, el guía y el descuento son estimaciones académicas. La cotización no confirma una reserva.',
        'boton' => 'Cotizar visita',
        'campos' => [
            'nombre' => ['Nombre completo del visitante', 'text'],
            'correo' => ['Correo electrónico', 'email'],
            'fecha_visita' => ['Fecha prevista de visita', 'date'],
            'recorrido' => ['Tipo de recorrido', 'select', [
                'basico' => 'Histórico básico', 'arquitectonico' => 'Arquitectónico', 'completo' => 'Cultural completo',
            ]],
            'adultos' => ['Cantidad de adultos', 'entero', 100],
            'estudiantes' => ['Cantidad de niños o estudiantes', 'entero', 100],
            'transporte' => ['Transporte', 'select', [
                'sin' => 'Sin transporte', 'compartido' => 'Compartido', 'privado' => 'Privado',
            ]],
            'guia' => ['Guía especializado', 'select', $siNo],
        ],
        'resultados' => [
            'subtotal_adultos' => 'Subtotal de adultos (Bs.)',
            'subtotal_estudiantes' => 'Subtotal de niños o estudiantes (Bs.)',
            'total_visitantes' => 'Total de visitantes',
            'costo_transporte' => 'Costo del transporte (Bs.)',
            'costo_guia' => 'Costo del guía (Bs.)',
            'descuento_porcentaje' => 'Descuento (%)',
            'importe_descuento' => 'Importe del descuento (Bs.)',
            'total_final' => 'Total final (Bs.)',
        ],
    ],
    'itinerarios' => [
        'tabla' => 'itinerarios_ruta',
        'pagina' => 'itinerario_ruta.php',
        'titulo' => 'Calcula un itinerario urbano',
        'descripcion' => 'Estima un trayecto por Tarija y un circuito alrededor del Castillo Azul. Las distancias, tiempos, consumos y tarifas son supuestos académicos y pueden variar respecto al recorrido real.',
        'boton' => 'Calcular itinerario',
        'campos' => [
            'partida' => ['Punto de partida', 'select', [
                'plaza' => 'Plaza Luis de Fuentes', 'central' => 'Mercado Central',
                'campesino' => 'Mercado Campesino', 'exterminal' => 'Exterminal',
            ]],
            'circuito' => ['Circuito', 'select', [
                'corto' => 'Corto', 'intermedio' => 'Intermedio', 'completo' => 'Completo',
            ]],
            'paradas' => ['Paradas fotográficas adicionales', 'entero', 20],
            'medio' => ['Medio de transporte', 'select', [
                'pie' => 'A pie', 'particular' => 'Vehículo particular',
                'publico' => 'Transporte público', 'taxi' => 'Taxi',
            ]],
        ],
        'resultados' => [
            'distancia_total' => 'Distancia total (km)',
            'tiempo_desplazamiento' => 'Tiempo de desplazamiento (min)',
            'tiempo_permanencia' => 'Tiempo de permanencia (min)',
            'tiempo_total' => 'Tiempo total (min)',
            'consumo_combustible' => 'Combustible estimado (L)',
            'costo_traslado' => 'Costo estimado del traslado (Bs.)',
        ],
    ],
    'evaluaciones' => [
        'tabla' => 'evaluaciones_turisticas',
        'pagina' => 'evaluacion_turistica.php',
        'titulo' => 'Evalúa tu experiencia',
        'descripcion' => 'Califica la visita del 1 (valor más bajo) al 5 (valor más alto). Para estimar el aporte al entorno se usan factores académicos de ejemplo: 75 % para visitantes locales, 65 % para nacionales y 55 % para extranjeros.',
        'boton' => 'Evaluar experiencia',
        'campos' => [
            'perfil' => ['Perfil del visitante', 'select', [
                'local' => 'Local de Tarija', 'nacional' => 'Nacional', 'extranjero' => 'Extranjero',
            ]],
            'conservacion' => ['Conservación y limpieza (1 a 5)', 'select', $calificaciones],
            'atencion' => ['Señalización, acceso y atención (1 a 5)', 'select', $calificaciones],
            'autenticidad' => ['Autenticidad cultural y entorno (1 a 5)', 'select', $calificaciones],
            'gasto' => ['Gasto realizado o estimado (Bs.)', 'importe', 100000],
            'buenas_practicas' => ['Aceptación de buenas prácticas ambientales', 'select', $siNo],
        ],
        'resultados' => [
            'indice_experiencia' => 'Índice de experiencia (sobre 5)',
            'categoria' => 'Categoría',
            'factor_retencion' => 'Factor de retención local',
            'aporte_economico' => 'Aporte económico estimado (Bs.)',
        ],
    ],
];
