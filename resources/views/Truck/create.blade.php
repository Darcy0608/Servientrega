@extends('layouts.app')

@section('content')

    <h1>Formulario Camiones</h1>
    <form action="{{ route('truck.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Placa:
            <br>
            <input type="text" name="placa">
        </label>
        <br>

        <label>
            Cilindrada:
            <br>
            <input type="text" name="cilindrada">
        </label>
        <br>

        <label>
            Modelo:
            <br>
            <input type="text" name="modelo">
        </label>
        <br><br>


        <label for="truker">Camioneros: </label>
        <select name="truker_id" id="truker_id" class="form-control">
            <option value="">Selecione un camionero</option>
            @foreach($trukers as $truker)
                <option value="{{$truker->id}}">
                    {{$truker->name}}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit" class="btn btn-success">Enviar Formulario</button>

    </form>

    @endsection