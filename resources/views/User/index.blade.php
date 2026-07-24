@extends('layouts.app')

@section('content')
<h1>Lista de Usuarios</h1>
<br>

<div class="container">

    <table id="idUser" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Direccion</th>
                <th>Celular</th>
                <th colspan="3">Acción</th>
            </tr>
        </thead>
        <tbody>

        <a href="{{ route('user.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Nuevo Usuario </a>

            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->nombre }}</td>
                    <td>{{ $user->direccion }}</td>
                    <td>{{ $user->celular }}</td>

                    <td>
                        <a href="{{ route('user.show', $user->id) }}">Mostrar</a>
                    </td>
                    <td>
                        <a href="{{ route('user.edit', $user->id) }}">Editar</a>
                    </td>
                    <td>
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST">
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