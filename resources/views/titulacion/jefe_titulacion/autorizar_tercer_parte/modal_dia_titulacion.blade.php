<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
        <div class="tw:divide-y tw:divide-gray-100 tw:rounded-lg tw:border tw:border-gray-200 tw:dark:border-gray-800">
            <a  class="active tw:block tw:px-4 tw:py-3 tw:text-center tw:bg-gray-200 tw:dark:bg-gray-700" style="font-size: 25px">{{ $horas[0]->horario_dia }}</a>
            @foreach($alumnos as $alumno)
                @if($horas[0]->id_horarios_dias == $alumno['id_horarios_dias'])
                    <a  class="tw:block tw:px-4 tw:py-3">
                        <h3 style="color: #2b2b2b">NO. CUENTA:  {{ $alumno['no_cuenta'] }}</h3>
                        <h4> NOMBRE DEL ESTUDIANTE: {{ $alumno['nombre_al'] }} {{ $alumno['apaterno'] }}  {{ $alumno['amaterno'] }}</h4>
                        <h5>CARRERA: {{ $alumno['carrera'] }} </h5>
                        <p>PRESIDENTE: {{ $alumno['presidente'] }}</p>
                        <p>SECRETARIO: {{ $alumno['secretario'] }}</p>
                        <p>VOCAL: {{ $alumno['vocal'] }}</p>
                        <p>SUPLENTE: {{ $alumno['suplente'] }}</p>
                    </a>
                @endif


            @endforeach

        </div>
    </div>
</div>

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
        <div class="tw:divide-y tw:divide-gray-100 tw:rounded-lg tw:border tw:border-gray-200 tw:dark:border-gray-800">
            <a  class="active tw:block tw:px-4 tw:py-3 tw:text-center tw:bg-gray-200 tw:dark:bg-gray-700" style="font-size: 25px">{{ $horas[1]->horario_dia }}</a>

        @foreach($alumnos as $alumno)
                @if($horas[1]->id_horarios_dias == $alumno['id_horarios_dias'])
                    <a  class="tw:block tw:px-4 tw:py-3">
                        <h3 style="color: #2b2b2b">NO. CUENTA:  {{ $alumno['no_cuenta'] }}</h3>
                        <h5> NOMBRE DEL ESTUDIANTE: {{ $alumno['nombre_al'] }} {{ $alumno['apaterno'] }}  {{ $alumno['amaterno'] }}</h5>
                        <h4>CARRERA: {{ $alumno['carrera'] }} </h4>
                        <p>PRESIDENTE: {{ $alumno['presidente'] }}</p>
                        <p>SECRETARIO: {{ $alumno['secretario'] }}</p>
                        <p>VOCAL: {{ $alumno['vocal'] }}</p>
                        <p>SUPLENTE: {{ $alumno['suplente'] }}</p>

                    </a>
                @endif


            @endforeach

        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
        <div class="tw:divide-y tw:divide-gray-100 tw:rounded-lg tw:border tw:border-gray-200 tw:dark:border-gray-800">
            <a  class="active tw:block tw:px-4 tw:py-3 tw:text-center tw:bg-gray-200 tw:dark:bg-gray-700" style="font-size: 25px">{{ $horas[2]->horario_dia }}</a>

        @foreach($alumnos as $alumno)
                @if($horas[2]->id_horarios_dias == $alumno['id_horarios_dias'])
                    <a  class="tw:block tw:px-4 tw:py-3">
                        <h3 style="color: #2b2b2b">NO. CUENTA:  {{ $alumno['no_cuenta'] }}</h3>
                        <h5> NOMBRE DEL ESTUDIANTE: {{ $alumno['nombre_al'] }} {{ $alumno['apaterno'] }}  {{ $alumno['amaterno'] }}</h5>
                        <h4>CARRERA: {{ $alumno['carrera'] }} </h4>
                        <p>PRESIDENTE: {{ $alumno['presidente'] }}</p>
                        <p>SECRETARIO: {{ $alumno['secretario'] }}</p>
                        <p>VOCAL: {{ $alumno['vocal'] }}</p>
                        <p>SUPLENTE: {{ $alumno['suplente'] }}</p>

                    </a>
                @endif


            @endforeach

        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
        <div class="tw:divide-y tw:divide-gray-100 tw:rounded-lg tw:border tw:border-gray-200 tw:dark:border-gray-800">
            <a  class="active tw:block tw:px-4 tw:py-3 tw:text-center tw:bg-gray-200 tw:dark:bg-gray-700" style="font-size: 25px">{{ $horas[3]->horario_dia }}</a>

        @foreach($alumnos as $alumno)
                @if($horas[3]->id_horarios_dias == $alumno['id_horarios_dias'])
                    <a  class="tw:block tw:px-4 tw:py-3">
                        <h3 style="color: #2b2b2b">NO. CUENTA:  {{ $alumno['no_cuenta'] }}</h3>
                        <h5> NOMBRE DEL ESTUDIANTE: {{ $alumno['nombre_al'] }} {{ $alumno['apaterno'] }}  {{ $alumno['amaterno'] }}</h5>
                        <h4>CARRERA: {{ $alumno['carrera'] }} </h4>
                        <p>PRESIDENTE: {{ $alumno['presidente'] }}</p>
                        <p>SECRETARIO: {{ $alumno['secretario'] }}</p>
                        <p>VOCAL: {{ $alumno['vocal'] }}</p>
                        <p>SUPLENTE: {{ $alumno['suplente'] }}</p>

                    </a>
                @endif


            @endforeach

        </div>
    </div>
</div>
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-8/12 tw:lg:ml-[16.6667%] tw:px-2">
        <div class="tw:divide-y tw:divide-gray-100 tw:rounded-lg tw:border tw:border-gray-200 tw:dark:border-gray-800">
            <a  class="active tw:block tw:px-4 tw:py-3 tw:text-center tw:bg-gray-200 tw:dark:bg-gray-700" style="font-size: 25px">{{ $horas[4]->horario_dia }}</a>

            @foreach($alumnos as $alumno)
                @if($horas[4]->id_horarios_dias == $alumno['id_horarios_dias'])
                    <a  class="tw:block tw:px-4 tw:py-3">
                        <h3 style="color: #2b2b2b">NO. CUENTA:  {{ $alumno['no_cuenta'] }}</h3>
                        <h5> NOMBRE DEL ESTUDIANTE: {{ $alumno['nombre_al'] }} {{ $alumno['apaterno'] }}  {{ $alumno['amaterno'] }}</h5>
                        <h4>CARRERA: {{ $alumno['carrera'] }} </h4>
                        <p>PRESIDENTE: {{ $alumno['presidente'] }}</p>
                        <p>SECRETARIO: {{ $alumno['secretario'] }}</p>
                        <p>VOCAL: {{ $alumno['vocal'] }}</p>
                        <p>SUPLENTE: {{ $alumno['suplente'] }}</p>

                    </a>
                @endif


            @endforeach

        </div>
    </div>
</div>