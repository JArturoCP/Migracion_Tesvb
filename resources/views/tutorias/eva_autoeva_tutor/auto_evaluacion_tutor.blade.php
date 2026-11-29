@extends('layouts.panel')
@include('tutorias.partials.recursos_panel', ['graficas' => true])
@section('content')
<div class="tw-pantalla">
<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-5/12 tw:ml-[25%] tw:px-2">
            <div class="tw:rounded-2xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03] tw:bg-green-100 tw:dark:bg-green-500/15 tw:text-gray-800 tw:dark:text-white/90 tw:text-center">
                <h3 >Cuestionario al tutor</h3>
            </div>
        </div>
    </div>
    <div>
        <p></p>
    </div>
    <form action="{{ url('/tutoras_evaluacion/auto_eveluacion/guardar_evaluacion')}}" class="" role="form" method="POST">
        {{ csrf_field() }}
        <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
            <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
                <div class="tw:mb-4">
                    <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                            <thead><p>Seleccione el tiempo que lleva como tutor.</p></thead>
                            <thead>
                                <th>Menos de 1 año</th>
                                <th>Entre 1 y 5 años</th>
                                <th>Entre 6 y 10 años</th>
                                <th>Entre 11 y 15 años</th>
                                <th>Entre 16 y 20 años</th>
                            </thead>
                            <tbody>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="id_tiempo"  value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="id_tiempo"  value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="id_tiempo"  value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="id_tiempo"  value="4" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="id_tiempo"  value="5" required></label></center></td>
                            </tbody>
                        </table>
</div>
                    </div>
                </div>
            </div>
        </div>
    <div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
        <div class="tw:w-10/12 tw:ml-[8.3333%] tw:px-2">
            <div class="tw:mb-4">
                <input class="tw:w-full tw:rounded-lg tw:border tw:border-gray-300 tw:dark:border-gray-700 tw:bg-transparent tw:px-4 tw:py-2.5 tw:text-sm tw:text-gray-800 tw:dark:text-white/90 tw:shadow-theme-xs tw:placeholder:text-gray-400 tw:focus:border-brand-300 tw:focus:ring-3 tw:focus:ring-brand-500/10 tw:focus:outline-hidden tw:disabled:bg-gray-50 tw:disabled:text-gray-500 tw:h-11" type="hidden" id="id_asigna_tutor" name="id_asigna_tutor" value=" {{ $tutores->id_asigna_tutor }}">
                <div class="tw:max-w-full tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800">
                        <div class="tw-tabla-contenedor tw:mb-6 tw:overflow-x-auto tw:rounded-xl tw:border tw:border-gray-200 tw:dark:border-gray-800 tw:bg-white tw:dark:bg-white/[0.03]">
<table class="tw-tabla tw-tabla-bordes">
                            <thead>
                                <p><strong>Instrucciones:</strong></p>
                                <p>De acuerdo con la siguiente escala, seleccione el espacio que corresponda a su respuesta.</p>
                            </thead>
                            <thead>
                                <th>Pregunta</th>
                                <th>Nada de acuerdo</th>
                                <th>Poco de acuerdo</th>
                                <th>De acuerdo</th>
                                <th>Totalmente de acuerdo</th>
                            </thead>
                            <tbody>
                                <td><label><strong>Satisfacción de su desempeño como tutor</strong></label></td>
                            </tbody>
                            <tbody>
                                <td><label>1.Considero que mi trabajo como tutor, ha fomentado la responsabilidad en mis tutorados.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta1" id="secion1_pregunta1" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>2. Considero motivantes para mí las reuniones con mis tutorados.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta2" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>3. Mi trabajo como tutor, ha sido una oportunidad de superación en el plano personal.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta3" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>4. Considero importante, que el alumno perciba que mi actitud es de atención a su persona.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta4" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>5. Los resultados positivos que percibo en mis tutorados son una motivación en mi trabajo como tutor.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta5" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta5" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta5" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta5" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>6. Mi trabajo como tutor, ha sido una oportunidad de superación para mí en el plano académico.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta6" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta6" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta6" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta6" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>7. Mi trabajo como tutor, me ha permitido una mejor comprensión de las problemáticas del estudiante.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta7" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta7" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta7" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta7" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                                <td><label>8. Mi trabajo como tutor, ha enriquecido mi actividad docente.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta8" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta8" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta8" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta8" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                            <td><label>9. Mi trabajo como tutor, me ocupa un tiempo, que sería más productivo.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta9" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta9" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta9" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta9" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                            <td><label>10. Mi experiencia como tutor la considero productiva.</label></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta10" value="1" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta10" value="2" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta10" value="3" required></label></center></td>
                                <td> <center><label class="tw:mr-4 tw:inline-flex tw:cursor-pointer tw:items-center tw:gap-2 tw:text-sm tw:text-gray-700 tw:dark:text-gray-300"><input class="tw:size-4 tw:shrink-0 tw:cursor-pointer tw:accent-brand-500" type="radio" name="secion1_pregunta10" value="4" required></label></center></td>
                            </tbody>
                            <tbody>
                        </table>
</div>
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
</div>
@endsection