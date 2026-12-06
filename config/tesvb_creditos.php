<?php

return [
    // TESVB, Autoevaluación SEAES, pp. 50–51: 235 de asignaturas, 10 de
    // residencia, 10 de servicio social y 5 de actividades complementarias.
    // https://tesvb.edomex.gob.mx/sites/vbravo.tecnm.mx/files/files/Transparencia%20y%20difusio%CC%81n/SEAES/Autoevaluacion_SEAES.pdf#page=50
    'requisitos' => ['academicos' => 255, 'complementarios' => 5],

    // Claves exactas de las retículas publicadas en la oferta del TESVB.
    // Una clave genérica, histórica o local solo se agrega con equivalencia documentada.
    // https://tesvb.edomex.gob.mx/oferta_educativa
    'programas' => [
        'administracion' => ['LADE-GCO-2023-01'],
        'arquitectura' => ['ARQE-ADC-2025-01'],
        'gastronomia' => ['GASE-SOB-2025-01'],
        'ingenieria-civil' => ['ICIE-CNS-2023-01'],
        'ingenieria-electrica' => ['IELE-DSE-2023-01'],
        'ingenieria-forestal' => ['IFOR-2010-226'],
        'ingenieria-industrial' => ['IINE-CMA-2023-01'],
        'ingenieria-mecatronica' => ['IMCE-STA-2025-01'],
        'ingenieria-sistemas' => ['ISIE-IAD-2026-01'],
        'turismo' => ['LTUE-LNT-2025-01'],
    ],

    // Etiquetas de materias del catálogo. Las claves de las actas no cambian.
    'claves_catalogo' => [
        'ISIE-IAD-2026-01' => [
            'ISC-RES' => 'RES-0001',
            'ISC-SSC' => 'SSC-0001',
            'ISC-ACC' => 'ACC-0001',
        ],
    ],
];
