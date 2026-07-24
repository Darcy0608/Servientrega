@extends('layouts.app')

@section('content')
    <h1>Actualizar Camioneros</h1>
    <br>

    <form action="{{ route('truck.update', $truck) }}" method="POST">

        @csrf
        @method('put')



        <label>
            Placa:
            <br>
            <input type="text" name="placa" value="{{ old('placa', $truck->placa)}}">
        </label>
        <br>

        <label>
            Cilindrada:
            <br>
            <input type="text" name="cilindrada"  value="{{ old('cilindrada', $truck->cilindrada)}}">
        </label>
        <br>
        
        <label>
            Modelo:
            <br>
            <input type="text" name="modelo"  value="{{ old('modelo', $truck->modelo)}}">
        </label>
        <br>
            
        
        <button type="submit">Actualizar</button>
        <br><br>

        <a href="{{ route('truck.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

    </form>
@endsection