@extends('layouts.app')

@section('content')
<h1>Lista de ..</h1>
<br>

<div class="container">

    <table id="idTruck" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Id</th>
                <th>Cilindrada</th>
                <th>Modelo</th>
                <th colspan="3">Acción</th>
            </tr>
        </thead>
        <tbody>

        <a href="{{ route('truck.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Nuevo camion</a>

            @foreach ($trucks as $truck)
                <tr>
                    <td>{{ $truck->id }}</td>
                    <td>{{ $truck->Placa }}</td>
                    <td>{{ $truck->Cilindrada }}</td>
                    <td>{{ $truck->Modelo}}</td>
                   
                    <td>
                        <a href="{{ route('truck.show', $truck->id) }}">Mostrar</a>
                    </td>
                    <td>
                        <a href="{{ route('truck.edit', $truck->id) }}">Editar</a>
                    </td>
                    <td>
                        <form action="{{ route('truck.destroy', $truck->id) }}" method="POST">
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