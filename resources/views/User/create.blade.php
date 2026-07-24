@extends('layouts.app')

@section('content')

    <h1>Formulario Usuarios</h1>

    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre') }}">
        </label>
        <br><br>

        <label>
            Direccion:
            <br>
            <input type="text" name="text" value="{{ old('descripcion') }}">
        </label>
        <br><br>

        <label>
            Celular:
            <br>
            <input type="number" name="celular">
        </label>
        <br><br>



        <button type="submit" class="btn btn-success">Enviar Formulario</button>

    </form>

@endsection