@extends('layouts.app')

@section('content')

    <h1>Formulario Paquetes</h1>
    <form action="{{ route('pakage.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Descripcion:
            <br>
            <input type="text" name="descripcion">
        </label>
        <br><br>

        <label>
            Direccion:
            <br>
            <input type="text" name="direccion">
        </label>
        <br><br>

        
        <label for="user">Usuarios: </label>
        <select name="user_id" id="user_id" class="form-control">
            <option value="">Selecione un usuario</option>
            @foreach($users as $user)
                <option value="{{$user->id}}">
                    {{$user->name}}
                </option>
            @endforeach
        </select>
        <br><br>

        <label for="truker">Camioneros: </label>
        <select name="truker_id" id="truker_id" class="form-control">
            <option value="">Selecione un ..</option>
            @foreach($trukers as $truker)
                <option value="{{$truker->id}}">
                    {{$truker->name}}
                </option>
            @endforeach
        </select>
        <br><br>

        
        <label for="province">Provincias: </label>
        <select name="province_id" id="province_id" class="form-control">
            <option value="">Selecione un ..</option>
            @foreach($provinces as $province)
                <option value="{{$province->id}}">
                    {{$province->name}}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit" class="btn btn-success">Enviar Formulario</button>

    </form>

    @endsection