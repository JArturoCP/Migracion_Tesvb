{{--
    Navegación del módulo SGOE dentro del panel. Antes era una barra Bootstrap propia (nombre y periodo,
    "Salir" y "Documentación"); el nombre, el periodo y Salir ya están en el header del panel.
--}}
<x-panel.pestanas :items="[
    ['etiqueta' => 'Inicio del SGOE', 'url' => url('/sgoe/inicio'), 'activa' => request()->is('sgoe/inicio')],
    ['etiqueta' => 'Documentación', 'url' => url('/sgoe/documentacion'), 'activa' => request()->is('sgoe/documentacion')],
]" data-sgoe-menu />
