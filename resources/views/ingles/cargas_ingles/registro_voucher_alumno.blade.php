<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <p>No. Cuenta: {{ $alumno->cuenta }}</p>
        <p>Nombre del usuario: {{ $alumno->nombre }} {{ $alumno->apaterno }} {{ $alumno->amaterno }}</p>
    </div>
</div>
<form id="form_enviar_registro" class="" action="{{url("/ingles/guardar_reg_alumno_excel_voucher/".$alumno->id_voucher)}}" role="form" method="POST" >
    {{ csrf_field() }}

<div class="tw:-mx-2 tw:flex tw:flex-wrap tw:gap-y-4 tw:not-last:mb-4">
    <div class="tw:w-full tw:lg:w-10/12 tw:lg:ml-[8.3333%] tw:px-2">
        <p>Desea agregar este usuario pendiente al excel para descargar</p>
    </div>
</div>
</form>