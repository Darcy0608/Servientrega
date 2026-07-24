@extends('layouts.app')

@section('content')
<h1>Lista de Provincias</h1>
<br>

<div class="container">

    <table id="idProvince" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Departamento</th>
                <th colspan="3">Acción</th>
            </tr>
        </thead>
        <tbody>

        <a href="{{ route('province.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Nueva Provincia </a>

            @foreach ($provinces as $province)
                <tr>
                    <td>{{ $province->id }}</td>
                    <td>{{ $province->nombre }}</td>
                    <td>{{ $province->departamento }}</td>

                    <td>
                        <a href="{{ route('province.show', $province->id) }}">Mostrar</a>
                    </td>
                    <td>
                        <a href="{{ route('province.edit', $province->id) }}">Editar</a>
                    </td>
                    <td>
                        <form action="{{ route('province.destroy', $province->id) }}" method="POST">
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