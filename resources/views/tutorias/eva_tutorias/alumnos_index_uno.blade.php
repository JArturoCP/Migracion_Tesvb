@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-5/12 tw:ml-[25%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-green-100 tw:dark:bg-green-500/15 tw:text-gray-800 tw:dark:text-white/90 tw:text-center">
                <h3 >Encuesta de evaluación al tutor</h3>
            </div>
        </div>
    </div>
    <div>
        <p></p>
    </div>
    <form action="{{ url('/tutoras_evaluacion/guardar_evaluacion')}}" class="" role="form" method="POST">
        {{ csrf_field() }}
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4">
                    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_asigna_tutor" name="id_asigna_tutor" value=" {{ $alumno->id_asigna_tutor }}">
                    <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_asigna_alumno" name="id_asigna_alumno" value=" {{ $alumno->id_asigna_alumno }}">
                    <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                        <thead>
                        <th>Nombre de la pregunta</th>
                        <th>Nada de acuerdo</th>
                        <th>Poco de acuerdo</th>
                        <th>De acuerdo</th>
                        <th>Totalmente de acuerdo</th>
                        </thead>
                        <tbody>
                        <td><label><strong>Percepción respecto a tu tutor(a) en la gestión</strong></label></td>
                        </tbody>
                        <tbody>
                        <td><label>1. Cuando ha sido necesario, mi tutor me ha canalizado a las instancias </label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>2. Mi tutor, ha mostrado interés por mis problemas académicos y ha sido un apoyo en los trámites.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>3. Mi tutor, me ha guiado respecto a estrategias de aprendizaje para las materias que considero difíciles.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>4. Mi tutor ha sido un factor importante, para facilitar mi integración a la institución.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label><strong>Percepción respecto a tu tutor(a) en la Actitud</strong></label></td>
                        </tbody>
                        <tbody>
                        <td><label>5. El trato de mi tutor ha sido siempre respetuoso.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta1" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta1" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta1" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta1" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>6. Asistir a las sesiones de tutorías ha sido motivante.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta2" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta2" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta2" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta2" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>7. El trabajo realizado en las sesiones de tutoría, me han estimulado hacia el estudio independiente.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta3" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta3" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta3" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta3" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>8. Mi tutor, ha mostrado interés en mis problemas personales.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta4" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta4" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta4" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta4" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>9. Mi tutor, no ha mostrado comportamiento de prepotencia.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta5" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta5" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta5" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta5" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>10. Mi tutor, no ha mostrado el comportamiento de acoso.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta6" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta6" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta6" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta6" value="4" required></label></center></td>
                        </tbody>
                        <tbody>
                        <td><label>11. Mi tutor, no ha mostrado el comportamiento de intimidación.</label></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta7" value="1" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta7" value="2" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta7" value="3" required></label></center></td>
                        <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion2_pregunta7" value="4" required></label></center></td>
                        </tbody>
                    </table>
</div>
                </div>
            </div>
        </div>
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-full tw:md:w-2/12 tw:md:ml-[75%] tw:px-2">
                <button type="submit" id="siguiente" class="tw:inline-flex tw:items-center tw:justify-center tw:rounded-lg tw:font-medium tw:transition tw:disabled:cursor-not-allowed tw:disabled:opacity-60 tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700 tw:gap-2 tw:px-4 tw:py-2.5 tw:text-sm">Siguiente</button>
            </div>
        </div>
    </form>
    <!--div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-full tw:md:w-2/12 tw:md:ml-[41.6667%] tw:px-2">
            <button type="button" id="siguiente" class="tw:bg-green-600 tw:text-white tw:shadow-theme-xs tw:hover:bg-green-700" >Siguiente</button>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready( function() {
            $("#siguiente").click(function (){

                var  optradio1 = $('input[name="secion1_pregunta1"]:checked').val();
                var  optradio2 = $('input[name="secion1_pregunta2"]:checked').val();
                var  optradio3 = $('input[name="secion1_pregunta3"]:checked').val();
                var  optradio4 = $('input[name="secion1_pregunta4"]:checked').val();
                var  optradio5 = $('input[name="secion2_pregunta1"]:checked').val();
                var  optradio6 = $('input[name="secion2_pregunta2"]:checked').val();
                var  optradio7 = $('input[name="secion2_pregunta3"]:checked').val();
                var  optradio8 = $('input[name="secion2_pregunta4"]:checked').val();
                var  optradio9 = $('input[name="secion2_pregunta5"]:checked').val();
                var  optradio10 = $('input[name="secion2_pregunta6"]:checked').val();
                var  optradio11 = $('input[name="secion2_pregunta7"]:checked').val();

                if(optradio1 != undefined && optradio2 != undefined && optradio3 != undefined && optradio4 != undefined && optradio5 != undefined && optradio6 != undefined && optradio7 != undefined && optradio8 != undefined && optradio9 != undefined && optradio10 != undefined && optradio11 != undefined ){
                    $("#siguiente").attr("disabled", true); // se utiliza para bloquear el boton
                    $("#form_encuesta").submit(); // se utiliza para el submit del formulario
                }
                else{
                    TNotify.alert("Pregunta vacia");
                }
            });
        });
    </script-->

</div>
@endsection

