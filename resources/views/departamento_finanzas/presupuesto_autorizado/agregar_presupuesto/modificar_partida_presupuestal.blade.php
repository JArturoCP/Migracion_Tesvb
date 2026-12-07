<form id="form_guardar_partida_mod" class="" action="{{url("/presupuesto_autorizado/guardar_mod_presupesto_partida/".$partida_reg->	id_presupuesto_aut)}}" role="form" method="POST" >
    {{ csrf_field() }}
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:px-2">
            <h3 class="tw:mb-3 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90">Partida presupuestal: {{ $partida_reg->clave_presupuestal }}  {{ $partida_reg->nombre_partida }}</h3>
        </div>
    </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de enero</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="enero_pres_mod" name="enero_pres_mod" type="number" step=".01" value="{{ $partida_reg->enero_pres }}" required></input>
            </div>
            <div id="pesos_enero_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->enero_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de febrero</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="febrero_pres_mod" name="febrero_pres_mod" type="number" step=".01" value="{{ $partida_reg->febrero_pres }}" required></input>
            </div>
            <div id="pesos_febrero_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->febrero_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de marzo</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="marzo_pres_mod" name="marzo_pres_mod" type="number" step=".01" value="{{ $partida_reg->marzo_pres }}" required></input>
            </div>
            <div id="pesos_marzo_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->marzo_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de abril</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="abril_pres_mod" name="abril_pres_mod" type="number" step=".01" value="{{ $partida_reg->abril_pres }}" required></input>
            </div>
            <div id="pesos_abril_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->abril_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de mayo</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="mayo_pres_mod" name="mayo_pres_mod" type="number" step=".01" value="{{ $partida_reg->mayo_pres }}" required></input>
            </div>
            <div id="pesos_mayo_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->mayo_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de junio</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="junio_pres_mod" name="junio_pres_mod" type="number" step=".01" value="{{ $partida_reg->junio_pres }}" required></input>
            </div>
            <div id="pesos_junio_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->junio_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de julio</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="julio_pres_mod" name="julio_pres_mod" type="number" step=".01" value="{{ $partida_reg->julio_pres }}" required></input>
            </div>
            <div id="pesos_julio_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->julio_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de agosto</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="agosto_pres_mod" name="agosto_pres_mod" type="number" step=".01" value="{{ $partida_reg->agosto_pres }}" required></input>
            </div>
            <div id="pesos_agosto_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->agosto_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de septiembre</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="septiembre_pres_mod" name="septiembre_pres_mod" type="number" step=".01" value="{{ $partida_reg->septiembre_pres }}" required></input>
            </div>
            <div id="pesos_septiembre_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->septiembre_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de octubre</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="octubre_pres_mod" name="octubre_pres_mod" type="number" step=".01" value="{{ $partida_reg->octubre_pres }}" required></input>
            </div>
            <div id="pesos_octubre_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->octubre_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>

    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de noviembre</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="noviembre_pres_mod" name="noviembre_pres_mod" type="number" step=".01" value="{{ $partida_reg->noviembre_pres }}" required></input>
            </div>
            <div id="pesos_noviembre_mod">
                <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->noviembre_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
        <div class="tw:w-full tw:lg:w-6/12 tw:px-2">
            <div class="tw:mb-4">
                <label>Ingresa presupuesto del mes de diciembre</label>
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" id="diciembre_pres_mod" name="diciembre_pres_mod" type="number" step=".01" value="{{ $partida_reg->diciembre_pres }}" required></input>
            </div>
            <div id="pesos_diciembre_mod">
             <h2 class="tw:mb-4 tw:text-base tw:font-semibold tw:text-gray-800 tw:dark:text-white/90"> {{ "$".number_format($partida_reg->diciembre_pres, 2, '.', ',') }}</h2>
            </div>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
    $("#enero_pres_mod").change(function (event) {
        var p_enero = event.target.value;
        if (isNaN(p_enero)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_enero_mod').empty();

        } else {
            var p_enero1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_enero);
            $('#pesos_enero_mod').empty();
            $('#pesos_enero_mod').append('<h2>' + p_enero1 + '</option>');
        }
    });

    $("#febrero_pres_mod").change(function (event) {
        var p_febrero = event.target.value;
        if (isNaN(p_febrero)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_febrero_mod').empty();

        } else {
            var p_febrero1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_febrero);
            $('#pesos_febrero_mod').empty();
            $('#pesos_febrero_mod').append('<h2>' + p_febrero1+ '</option>');
        }
    });

    $("#marzo_pres_mod").change(function (event) {
        var p_marzo = event.target.value;
        if (isNaN(p_marzo)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_marzo_mod').empty();

        } else {
            var p_marzo1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_marzo);
            $('#pesos_marzo_mod').empty();
            $('#pesos_marzo_mod').append('<h2>' + p_marzo1+ '</option>');
        }
    });

    $("#abril_pres_mod").change(function (event) {
        var p_abril = event.target.value;
        if (isNaN(p_abril)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_abril_mod').empty();

        } else {
            var p_abril1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_abril);
            $('#pesos_abril_mod').empty();
            $('#pesos_abril_mod').append('<h2>' + p_abril1+ '</option>');
        }
    });

    $("#mayo_pres_mod").change(function (event) {
        var p_mayo = event.target.value;
        if (isNaN(p_mayo)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_mayo_mod').empty();

        } else {
            var p_mayo1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_mayo);
            $('#pesos_mayo_mod').empty();
            $('#pesos_mayo_mod').append('<h2>' + p_mayo1+ '</option>');
        }
    });

    $("#junio_pres_mod").change(function (event) {
        var p_junio = event.target.value;
        if (isNaN(p_junio)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_junio_mod').empty();

        } else {
            var p_junio1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_junio);
            $('#pesos_junio_mod').empty();
            $('#pesos_junio_mod').append('<h2>' + p_junio1+ '</option>');
        }
    });

    $("#julio_pres_mod").change(function (event) {
        var p_julio = event.target.value;
        if (isNaN(p_julio)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_julio_mod').empty();

        } else {
            var p_julio1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_julio);
            $('#pesos_julio_mod').empty();
            $('#pesos_julio_mod').append('<h2>' + p_julio1+ '</option>');
        }
    });

    $("#agosto_pres_mod").change(function (event) {
        var p_agosto = event.target.value;
        if (isNaN(p_agosto)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_agosto_mod').empty();

        } else {
            var p_agosto1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_agosto);
            $('#pesos_agosto_mod').empty();
            $('#pesos_agosto_mod').append('<h2>' + p_agosto1+ '</option>');
        }
    });

    $("#septiembre_pres_mod").change(function (event) {
        var p_septiembre = event.target.value;
        if (isNaN(p_septiembre)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_septiembre_mod').empty();

        } else {
            var p_septiembre1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_septiembre);
            $('#pesos_septiembre_mod').empty();
            $('#pesos_septiembre_mod').append('<h2>' + p_septiembre1+ '</option>');
        }
    });

    $("#octubre_pres_mod").change(function (event) {
        var p_octubre = event.target.value;
        if (isNaN(p_octubre)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_octubre_mod').empty();

        } else {
            var p_octubre1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_octubre);
            $('#pesos_octubre_mod').empty();
            $('#pesos_octubre_mod').append('<h2>' + p_octubre1+ '</option>');
        }
    });

    $("#noviembre_pres_mod").change(function (event) {
        var p_noviembre = event.target.value;
        if (isNaN(p_noviembre)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_noviembre_mod').empty();

        } else {
            var p_noviembre1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_noviembre);
            $('#pesos_noviembre_mod').empty();
            $('#pesos_noviembre_mod').append('<h2>' + p_noviembre1+ '</option>');
        }
    });

    $("#diciembre_pres_mod").change(function (event) {
        var p_diciembre = event.target.value;
        if (isNaN(p_diciembre)) {
            TNotify.alert("el presupuesto debe ser un numero");
            $('#pesos_diciembre_mod').empty();

        } else {
            var p_diciembre1 = new Intl.NumberFormat("es-MX", {
                style: "currency",
                currency: "MXN"
            }).format(p_diciembre);
            $('#pesos_diciembre_mod').empty();
            $('#pesos_diciembre_mod').append('<h2>' + p_diciembre1+ '</option>');
        }
    });
    });
</script>