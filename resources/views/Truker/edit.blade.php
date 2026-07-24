@extends('layouts.app')

@section('content')
    <h1>Actualizar Camioneros</h1>
    <br>

    <form action="{{ route('truker.update', $truker) }}" method="POST">

        @csrf
        @method('put')



        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre', $truker->nombre)}}">
        </label>
        <br>

        <label>
            Celular:
            <br>
            <input type="number" name="celular" value="{{ old('celular', $truker->celular)}}">
        </label>
        <br>

        <label>
            Poblacion:
            <br>
            <input type="number" name="poblacion"  value="{{ old('poblacion', $truker->poblacion)}}">
        </label>
        <br>

        <label>
            Salario:
            <br>
            <input type="number" name="salario"  value="{{ old('salario', $truker->salario)}}">
        </label>
        <br><br>
        
        
        <button type="submit">Actualizar</button>
        <br><br>

        <a href="{{ route('truker.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

    </form>
@endsection