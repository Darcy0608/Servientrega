@extends('layouts.app')

@section('content')

    <h1>Formulario Provincia</h1>

    <form action="{{ route('province.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre') }}">
        </label>
        <br><br>

        <label>
            Departamento:
            <br>
            <input type="text" name="departamento" value="{{ old('departamento') }}">
        </label>
        <br><br>


        <button type="submit" class="btn btn-success">Enviar Formulario</button>

    </form>

@endsection