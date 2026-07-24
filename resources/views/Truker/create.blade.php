@extends('layouts.app')

@section('content')

    <h1>Formulario Camioneros</h1>

    <form action="{{ route('truker.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre') }}">
        </label>
        <br><br>

        <label>
            Celular:
            <br>
            <input type="number" name="celular" value="{{ old('celular')}}">
        </label>
        <br><br>

        <label>
            Poblacion:
            <br>
            <input type="number" name="poblacion" value="{{ old('poblacion') }}">
        </label>
        <br><br>

        <label>
            Salario:
            <br>
            <input type="number" name="salario" value="{{ old('salario') }}">
        </label>
        <br><br>



        <button type="submit" class="btn btn-success">Enviar Formulario</button>

    </form>

@endsection