<?php

return [
    // El piloto se limita a local y testing, aunque se active alguna de estas opciones.
    'proveedores' => [
        'institucional' => env('NOTIFICACIONES_ESTUDIANTILES_INSTITUCIONAL', false),
        'becas' => env('NOTIFICACIONES_ESTUDIANTILES_BECAS', false),
        'carga_academica' => env('NOTIFICACIONES_ESTUDIANTILES_CARGA', false),
    ],
    'observaciones_carga' => env('NOTIFICACIONES_ESTUDIANTILES_OBSERVACIONES_CARGA', false),
    // Sólo para la interfaz sintética en local o testing, sin mover el aviso del dashboard.
    'previsualizar_institucional' => false,
];
