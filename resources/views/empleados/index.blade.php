@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Listado de Empleados</h1>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary">Nuevo empleado</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $emp)
                <tr>
                    <td>{{ $emp->numero_documento }}</td>
                    <td>{{ $emp->nombres_apellidos }}</td>
                    <td>
                        <a href="{{ route('empleados.show', $emp) }}" class="btn btn-sm btn-secondary">PDF</a>
                        <a href="{{ route('empleados.edit', $emp) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('empleados.destroy', $emp) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
