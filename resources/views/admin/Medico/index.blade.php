@extends('adminlte::page')

@section('content')
<a href="{{ route('admin.medico.create') }}" class="btn btn-primary">Nuevo Médico</a>

<table class="table mt-3">
    <tr>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Especialidad</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

    @foreach($medicos as $medico)
    <tr>
        <td>{{ $medico->nombre }}</td>
        <td>{{ $medico->apellidos }}</td>
        <td>{{ $medico->especialidad }}</td>
        <td>{{ $medico->telefono }}</td>
        <td>
            <a href="{{ route('admin.medicos.edit', $medico->id) }}" class="btn btn-success">Editar</a>

            <form action="{{ route('admin.medicos.destroy', $medico->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@stop