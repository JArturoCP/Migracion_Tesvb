@php
    $opciones = [
        'SOLTERO' => 'Soltero(a)',
        'CASADO' => 'Casado(a)',
        'DIVORCIADO' => 'Divorciado(a)',
        'UNION LIBRE' => 'Unión libre',
        'VIUDO' => 'Viudo(a)',
    ];
    $estado = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::ascii(
        \Illuminate\Support\Str::squish((string) $estadoCivil)
    ));
    $estado = match ($estado) {
        'SOLTERA', 'SOLTERO(A)' => 'SOLTERO',
        'CASADA', 'CASADO(A)' => 'CASADO',
        'DIVORCIADA', 'DIVORCIADO(A)' => 'DIVORCIADO',
        'VIUDA', 'VIUDO(A)' => 'VIUDO',
        default => $estado,
    };
@endphp

<option value="" disabled @selected(!isset($opciones[$estado]))>Selecciona una opción</option>
@foreach ($opciones as $valor => $etiqueta)
    <option value="{{ $valor }}" @selected($estado === $valor)>{{ $etiqueta }}</option>
@endforeach
