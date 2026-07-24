@extends('layouts.app')

@section('content')
    <h1>Actualizar Provincia</h1>
    <br>

    <form action="{{ route('province.update', $province) }}" method="POST">

        @csrf
        @method('put')



        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre', $province->nombre)}}">
        </label>
        <br>
        <label>
            Departamento:
            <br>
            <input type="text" name="departamento"  value="{{ old('departamento', $province->departamento)}}">
        </label>
        <br><br>
        
        
        <button type="submit">Actualizar Provincia</button>
        <br><br>

        <a href="{{ route('province.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

    </form>
@endsection