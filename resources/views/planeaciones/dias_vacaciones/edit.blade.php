<div class="modal tw-modal-compat fade" id="open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}" role="dialog" data-panel-modal hidden aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('dias_vacaciones.update', $vacaciones->first()->id_vacaciones) }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Modificar fechas de vacaciones</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card-body">
                                    @method('PATCH')
                                    @csrf
                                    <div class="box box-info padding-1">
                                        <div class="box-body">
                                            <div class="form-group">
                                                <label for="Inicio de Vacaciones">Inicio De Vacaciones</label>
                                                <input type="date" name="fecha_inicio" class="form-control datepicker{{$errors->has('fecha_inicio') ? ' is-invalid' : ''}}" placeholder="fecha_inicio" value="{{ $vacaciones->f_inicio }}">
                                                {!! $errors->first('fecha_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                            </div>

                                            <div class="form-group">
                                                <label for="Fin de vacaciones">Fin De Vacaciones</label>
                                                <input type="date" name="fecha_final" class="form-control datepicker{{$errors->has('fecha_final') ? ' is-invalid' : ''}}" placeholder="fecha_final" value="{{ $vacaciones->f_final }}">
                                                {!! $errors->first('fecha_final', '<div class="invalid-feedback">:message</div>') !!}
                                            </div>

                                            <div class="form-group">
                                                <label for="id_periodo">Periodo</label>
                                                <select name="id_periodo" id="periodo_select2" class="form-control">
                                                    @foreach ($periodos as $periodo)
                                                        <option value="{{ $periodo->id_periodo }}" {{ $vacaciones->periodo->id_periodo == $periodo->id_periodo ? 'selected' : '' }} data-fecha="{{ $periodo->fecha_inicio }}">
                                                            {{ $periodo->periodo }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

@once
<script>
    $(document).ready(function(){
        // Inicializar el datepicker para los campos de fecha
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
        });

        // Validación de la fecha de fin
        $('[id^=open_modal_editVacaciones] input[name="fecha_final"]').change(function() {
            var fechaInicio = new Date($(this).closest('form').find('input[name="fecha_inicio"]').val());
            var fechaFin = new Date($(this).val());

            if (fechaFin < fechaInicio) {
                TNotify.warning("La fecha de fin no puede ser menor que la fecha de inicio.");
                $(this).val('');
            }
        });

        // Filtrar los periodos
        function filterPeriodos() {
            var options = $('#periodo_select2 option');
            var currentDate = new Date();
            var currentYear = currentDate.getFullYear();
            var currentMonth = currentDate.getMonth();
            var previousPeriod = null;
            var currentPeriod = null;
            var nextPeriod = null;

            options.each(function() {
                var optionDate = new Date($(this).data('fecha'));
                if (!currentPeriod && (optionDate.getFullYear() > currentYear || (optionDate.getFullYear() === currentYear && optionDate.getMonth() > currentMonth))) {
                    nextPeriod = this;
                } else if (optionDate.getFullYear() < currentYear || (optionDate.getFullYear() === currentYear && optionDate.getMonth() < currentMonth)) {
                    previousPeriod = this;
                } else if (!currentPeriod) {
                    currentPeriod = this;
                }
            });

            var visibleOptions = [];
            if (previousPeriod) visibleOptions.push(previousPeriod);
            if (currentPeriod) visibleOptions.push(currentPeriod);
            if (nextPeriod) visibleOptions.push(nextPeriod);

            $('#periodo_select2').empty().append(visibleOptions);
        }

        // Ejecutar el filtro al cargar la página
        filterPeriodos();
    });
</script>
@endonce
