@extends('layouts.app')

@section('content')
<h1>Lista de ..</h1>
<br>

<div class="container">

    <table id="idPakage" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Id</th>
                <th>Descripcion</th>
                <th>Direccion</th>
                <th colspan="3">Acción</th>
            </tr>
        </thead>
        <tbody>

        <a href="{{ route('pakage.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Nueva .. </a>

            @foreach ($pakages as $pakage)
                <tr>
                    <td>{{ $pakage->id }}</td>
                    <td>{{ $pakage->Descripcion }}</td>
                    <td>{{ $pakage->Direccion }}</td>
                   
                    <td>
                        <a href="{{ route('pakage.show', $pakage->id) }}">Mostrar</a>
                    </td>
                    <td>
                        <a href="{{ route('pakage.edit', $pakage->id) }}">Editar</a>
                    </td>
                    <td>
                        <form action="{{ route('pakage.destroy', $pakage->id) }}" method="POST">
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