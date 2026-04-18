@extends('adminlte::page')

@section('content')
<form action="{{ route('admin.medico.update', $medico->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $medico->nombre }}" class="form-control"><br>
<input type="text" name="apellido" value="{{ $medico->apellido }}" class="form-control"><br>
<input type="text" name="especialidad" value="{{ $medico->especialidad }}" class="form-control"><br>
<input type="text" name="telefono" value="{{ $medico->telefono }}" class="form-control"><br>

<button class="btn btn-success">Actualizar</button>

</form>
@stop