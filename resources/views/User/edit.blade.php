@extends('layouts.app')

@section('content')
    <h1>Actualizar Usuario</h1>
    <br>

    <form action="{{ route('user.update', $user) }}" method="POST">

        @csrf
        @method('put')



        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre', $user->nombre)}}">
        </label>
        <br>
        <label>
            Direccion:
            <br>
            <input type="text" name="direccion"  value="{{ old('direccion', $user->direccion)}}">
        </label>
        <br>
        <label>
            Celular:
            <br>
            <input type="number" name="celular" value="{{ old('celular', $user->celular)}}">
        </label>
        <br><br>
        
        <button type="submit">Actualizar Usuario</button>
        <br><br>

        <a href="{{ route('user.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

    </form>
@endsection