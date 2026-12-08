@once
    @include('partials.panel.notificaciones_estudiante_estilos')
    @include('partials.panel.notificaciones_estudiante_script')
@endonce

@php
    $pilotoNotificaciones = app()->environment(['local', 'testing']);
    $mostrarAvisoInstitucional = $pilotoNotificaciones
        && config('notificaciones_estudiantiles.previsualizar_institucional') === true;
    $consultaInicialNotificaciones = $pilotoNotificaciones
        && config('notificaciones_estudiantiles.proveedores.becas') !== true
        && (config('notificaciones_estudiantiles.proveedores.carga_academica') === true
            || ($mostrarAvisoInstitucional && config('notificaciones_estudiantiles.proveedores.institucional') === true));
@endphp

<div class="panel-avisos" data-tema-estudiantil="tailadmin"
    data-endpoint="{{ route('panel.notificaciones', [], false) }}"
    data-ambito="{{ \App\Services\Panel\Notificaciones\ServicioNotificaciones::ambitoDeCuenta((string) auth()->id()) }}"
    data-login="{{ route('login', [], false) }}" data-salir="{{ url('/logout') }}"
    data-becas="{{ route('beca_estimulo.index', [], false) }}"
    data-carga="{{ route('checar_carga.index', [], false) }}"
    data-institucional="{{ $mostrarAvisoInstitucional ? 'si' : 'no' }}"
    data-consulta-inicial="{{ $consultaInicialNotificaciones ? 'si' : 'no' }}"
    x-data="campanaEstudiantil"
    @load.window.once="programarConsultaDiferida()"
    @click.outside="cerrar()"
    @keydown.escape.window="if (abierto) { $event.stopPropagation(); cerrar(true) }"
    @submit.capture.document="alSalir($event)"
    @visibilitychange.document="document.hidden ? suspenderContexto() : programarConsultaDiferida()"
    @blur.window="suspenderContexto()"
    @focus.window="programarConsultaDiferida()"
    @pagehide.window="suspenderContexto()"
    @pageshow.window="alRestaurar($event)">
    <button type="button" x-ref="campana" @click="alternar(); isApplicationMenuOpen = false"
        :aria-expanded="abierto.toString()" aria-expanded="false" aria-controls="panel-notificaciones-estudiante"
        :aria-label="etiquetaContador ? 'Notificaciones, ' + etiquetaContador : 'Notificaciones'" aria-label="Notificaciones"
        :title="totalParcial && contadorVisible ? 'Disponibilidad parcial' : null"
        class="panel-avisos__boton tw:inline-flex tw:size-11 tw:items-center tw:justify-center tw:rounded-[10px] tw:border tw:border-gray-300 tw:text-gray-700 tw:hover:bg-gray-50 tw:dark:border-gray-700 tw:dark:text-gray-200 tw:dark:hover:bg-gray-800">
        <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
        </svg>
        <span x-ref="insignia" hidden x-cloak x-show.important="contadorVisible" x-text="totalParcial ? total + '+' : total"
            class="panel-avisos__contador" aria-hidden="true"></span>
    </button>

    <section id="panel-notificaciones-estudiante" x-ref="panel" hidden aria-labelledby="panel-notificaciones-titulo"
        x-cloak x-show.important="abierto" class="panel-avisos__panel">
        <div class="panel-avisos__cabecera">
            <div>
                <h2 id="panel-notificaciones-titulo">Notificaciones</h2>
                <p x-show.important="contadorVisible" x-text="etiquetaContador" class="panel-avisos__total"></p>
            </div>
            <button type="button" x-ref="cerrarOAcceder" @click="cerrar(true)" class="panel-avisos__cerrar" aria-label="Cerrar notificaciones">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        <div class="panel-avisos__contenido" :tabindex="avisos.length > 0 ? 0 : null">
            <div role="status" aria-atomic="true">
                <p x-show.important="mensajeEstado" x-text="mensajeEstado" class="panel-avisos__estado"></p>
                <span class="tw:sr-only" x-show.important="contadorVisible" x-text="etiquetaContador"></span>
            </div>
            <button type="button" x-show.important="estado === 'error'" @click="consultar(); $refs.cerrarOAcceder.focus()"
                class="panel-avisos__accion">Reintentar</button>
            <a href="{{ url('/home') }}" x-show.important="['sesion', 'sin_acceso'].includes(estado)" class="panel-avisos__accion">Volver al inicio</a>

            <ul x-show.important="avisos.length > 0" class="panel-avisos__lista" role="list">
                <template x-for="aviso in avisos" :key="aviso.id">
                    <li class="panel-avisos__aviso">
                        <span class="panel-avisos__icono" aria-hidden="true">
                            @foreach (['conversacion', 'medalla', 'formularios', 'paginas'] as $iconoPermitido)
                                <span x-show.important="aviso.icono === '{{ $iconoPermitido }}'">
                                    @include('partials.panel.iconos.'.$iconoPermitido)
                                </span>
                            @endforeach
                        </span>
                        <div>
                            <h3 x-text="aviso.titulo"></h3>
                            <p x-text="aviso.mensaje" class="panel-avisos__mensaje"></p>
                            <p x-show.important="aviso.periodo || aviso.fecha" class="panel-avisos__detalle">
                                <span x-text="aviso.periodo"></span>
                                <span x-show.important="aviso.periodo && aviso.fecha"> · </span>
                                <span x-show.important="aviso.fecha" x-text="'Inicio programado ' + aviso.fecha"></span>
                            </p>
                            <template x-if="aviso.destino">
                                <a :href="aviso.destino" class="panel-avisos__accion"
                                    :aria-label="(aviso.accionable ? 'Ir al trámite' : 'Ver en el módulo') + ': ' + aviso.titulo"
                                    x-text="aviso.accionable ? 'Ir al trámite' : 'Ver en el módulo'"></a>
                            </template>
                        </div>
                    </li>
                </template>
            </ul>
        </div>
    </section>
</div>
