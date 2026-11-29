@extends('layouts.panel')
@section('title', 'Inicio')
@include('partials.panel.recursos_app')
@section('content')
<div class="tw-pantalla">
<?php
  $direccion=Session::get('ip');
?>
<main>
<div>
	
	<div class="tw:w-full tw:lg:w-4/12 tw:lg:ml-[33.3333%] tw:px-2">
		<label class="tw:mb-4 tw:rounded-xl tw:border tw:p-4 tw:text-sm tw:border-red-200 tw:bg-red-50 tw:dark:bg-red-500/15 tw:text-red-700"  data-toggle="tab" >{{$mensage_carga}}</label> 
	</div>
</div>
</main>

<script>
	TNotify.alert('hola');
		@if(isset($mensage_carga))
		
		setTimeout(myFunction, 2000); 

		function myFunction(){
			
var direccion="{{$direccion}}";
		window.location.href="/consulta_actividades/";
		//window.location.href="http://"+direccion+":8000/
		}
		@endif
	
</script>
</div>
@endsection