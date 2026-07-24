@extends('layouts.app')

@section('content')
<h1>Lista de Camioneros</h1>
<br>

<div class="container">

    <table id="idTruker" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Celular</th>
                <th>Poblacion</th>
                <th>Salario</th>
                <th colspan="3">Acción</th>
            </tr>
        </thead>
        <tbody>

        <a href="{{ route('truker.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Nuevo Camionero</a>

            @foreach ($trukers as $truker)
                <tr>
                    <td>{{ $truker->id }}</td>
                    <td>{{ $truker->nombre }}</td>
                    <td>{{ $truker->celular }}</td>
                    <td>{{ $truker->poblacion }}</td>
                    <td>{{ $truker->salario }}</td>

                    <td>
                        <a href="{{ route('truker.show', $truker->id) }}">Mostrar</a>
                    </td>
                    <td>
                        <a href="{{ route('truker.edit', $truker->id) }}">Editar</a>
                    </td>
                    <td>
                        <form action="{{ route('truker.destroy', $truker->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection