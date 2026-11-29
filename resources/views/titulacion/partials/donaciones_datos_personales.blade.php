<x-panel.tarjeta titulo="Donación de libros" v-if="docu.id_tipo_donaciones == 1">
    <x-slot:acciones>
        <x-panel.boton tamano="sm" v-on:click="agregar_donacion_libro">Agregar libro</x-panel.boton>
    </x-slot:acciones>

    <div v-if="contar_libro > 0">
        <x-panel.tabla compacta desplazable="Libros donados">
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Editorial</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="libro in libros" track-by="id_titulo_libro">
                    <td v-text="libro.titulo"></td>
                    <td v-text="libro.autor"></td>
                    <td v-text="libro.editorial"></td>
                    <td>
                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" v-on:click="modificar_libro(libro)">Editar</x-panel.boton>
                            <x-panel.boton variante="contorno-peligro" tamano="sm" v-on:click="eliminar_libro(libro)">Eliminar</x-panel.boton>
                        </div>
                    </td>
                </tr>
            </tbody>
        </x-panel.tabla>
    </div>
    <x-panel.vacio v-if="contar_libro == 0" titulo="Sin libros registrados" />
</x-panel.tarjeta>

<x-panel.tarjeta titulo="Donación de equipo o material didáctico" v-if="docu.id_tipo_donaciones == 2">
    <x-slot:acciones>
        <x-panel.boton tamano="sm" v-on:click="agregar_donacion_computo">Agregar equipo o material</x-panel.boton>
    </x-slot:acciones>

    <div v-if="contar_computo > 0">
        <x-panel.tabla compacta desplazable="Equipo o material didáctico donado">
            <thead>
                <tr>
                    <th scope="col">Equipo o material</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Folio fiscal</th>
                    <th scope="col">Tienda</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="equipo in computo" track-by="id_equipo_computo">
                    <td v-text="equipo.nombre_equipo"></td>
                    <td v-text="equipo.descripcion"></td>
                    <td v-text="equipo.folio_fiscal"></td>
                    <td v-text="equipo.nombre_tienda"></td>
                    <td>
                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                            <x-panel.boton variante="contorno-primario" tamano="sm" v-on:click="modificar_computo(equipo)">Editar</x-panel.boton>
                            <x-panel.boton variante="contorno-peligro" tamano="sm" v-on:click="eliminar_computo(equipo)">Eliminar</x-panel.boton>
                        </div>
                    </td>
                </tr>
            </tbody>
        </x-panel.tabla>
    </div>
    <x-panel.vacio v-if="contar_computo == 0" titulo="Sin equipo o material registrado" />
</x-panel.tarjeta>

<div class="tw:flex tw:flex-wrap tw:justify-end tw:gap-3"
    v-if="docu.id_tipo_donaciones == 3 || (docu.id_tipo_donaciones == 1 && contar_libro > 0) || (docu.id_tipo_donaciones == 2 && contar_computo > 0)">
    @if ($revision)
        <x-panel.boton variante="advertencia" v-on:click="enviar_modificacion_alumno">Solicitar correcciones</x-panel.boton>
        <x-panel.boton variante="exito" v-on:click="autorizar_datos_alumno">Autorizar datos</x-panel.boton>
    @else
        <x-panel.boton variante="exito" v-if="docu.id_estado_enviado == 0" v-on:click="enviar_datos_alumno">Enviar datos</x-panel.boton>
        <x-panel.boton variante="exito" v-if="docu.id_estado_enviado == 2" v-on:click="enviar_datos_alumno_mod">Enviar correcciones</x-panel.boton>
    @endif
</div>
