@if ($registro_estado->id_estado == 1 || $registro_estado->id_estado == 3)
    <x-panel.alerta tipo="advertencia" titulo="Solicitud en revisión" data-aviso-beca="advertencia">
        <p>Tu solicitud de estímulo{{ $porcentajeSolicitud !== null ? " del {$porcentajeSolicitud} %" : '' }}
            se envió a la Subdirección de Servicios Escolares.</p>
        <p>Consulta los resultados en las fechas señaladas en la convocatoria.</p>
    </x-panel.alerta>
@elseif ($registro_estado->id_estado == 2 || $registro_estado->id_estado == 4)
    <x-panel.alerta tipo="error" titulo="Tu solicitud fue rechazada" data-aviso-beca="error" />
@elseif ($registro_estado->id_estado == 5)
    @php($mensajeAutorizacion = $porcentajeSolicitud !== null
        ? "Tu solicitud de estímulo económico del {$porcentajeSolicitud} % ha sido autorizada."
        : 'Tu solicitud de estímulo económico ha sido autorizada. El porcentaje no está disponible para consulta.')

    <x-panel.alerta tipo="exito" titulo="Estímulo económico autorizado" data-aviso-beca="exito"
        id="beca-autorizada" tabindex="-1">
        <p>{{ $mensajeAutorizacion }}</p>
        @if ($mostrarImpresion)
            <x-panel.boton :href="url('/beca_estimulo/academico_solicitud/'.$registro_estado->id_autorizar)"
                variante="secundario" target="_blank" rel="noopener" class="beca-aviso-accion">Imprimir solicitud</x-panel.boton>
        @endif
    </x-panel.alerta>

    @if ($mostrarFelicitacion)
        @push('scripts')
            <script>
                (() => {
                    const aviso = document.getElementById('beca-autorizada');
                    const ventana = window.Swal;
                    if (!ventana) return;

                    ventana.fire({
                        icon: 'success',
                        titleText: '¡Felicidades!',
                        text: @js($mensajeAutorizacion),
                        confirmButtonText: 'Entendido',
                        theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
                        animation: false,
                        allowOutsideClick: false,
                        returnFocus: false,
                        customClass: { popup: 'beca-felicitacion' },
                        didClose: () => aviso.focus({ preventScroll: true }),
                    });

                    // Evita restaurar una ventana abierta desde la caché de navegación del navegador.
                    window.addEventListener('pagehide', () => {
                        if (ventana.getPopup()?.classList.contains('beca-felicitacion')) ventana.close();
                    }, { once: true });
                })();
            </script>
        @endpush
    @endif
@endif