@extends('layouts.app')

@section('content')
    <h1>Actualizar ..</h1>
    <br>

    <form action="{{ route('pakage.update', $pakage) }}" method="POST">

        @csrf
        @method('put')



        <label>
            Descripcion:
            <br>
            <input type="text" name="descripcion" value="{{ old('descripcion', $pakage->descripcion)}}">
        </label>
        <br>
        <label>
            Direccion:
            <br>
            <input type="text" name="direccion"  value="{{ old('direccion', $pakage->direccion)}}">
        </label>
        <br>
            
        
        <button type="submit">Actualizar</button>
        <br><br>

        <a href="{{ route('pakage.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

    </form>
@endsection