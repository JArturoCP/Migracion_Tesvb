{{--
    Abre al cargar el modal que pida la sesión: 'abrir_modal' (las rutas create/edit que ya no son páginas
    redirigen al listado con el id del modal) o, si volvió con errores de validación, el del campo oculto _modal.
--}}
@push('scripts')
    <script>
        $(function () {
            var abrir = @json(($errors->any() ? old('_modal') : null) ?: session('abrir_modal'));
            if (abrir) { $(document.getElementById(abrir)).modal('show'); }
        });
    </script>
@endpush
