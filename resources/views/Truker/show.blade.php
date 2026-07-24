@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        <div class="card shadow-lg border-0">

            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">
                    {{ $truker['nombre'] }}
                </h3>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">ID</label>
                        <div class="form-control">
                            {{ $truker['id'] }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Nombre</label>
                        <div class="form-control">
                            {{ $truker['nombre'] }}
                        </div>
                    </div>

                <div class="mb-3">
                    <label class="fw-bold">Celular</label>
                    <div class="form-control">
                        {{ $truker['celular'] }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Poblacion</label>
                    <div class="form-control">
                        {{ $truker['poblacion'] }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Salario</label>
                    <div class="form-control">
                        {{ $truker['salario'] }}
                    </div>
                </div>

                <hr>

                <div class="row">

                    <div class="col-md-6">
                        <label class="fw-bold">Fecha de creación</label>
                        <div class="form-control">
                            {{ \Carbon\Carbon::parse($truker['created_at'])->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-bold">Última actualización</label>
                        <div class="form-control">
                            {{ \Carbon\Carbon::parse($truker['updated_at'])->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <br>
            <a href="{{ route('truker.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver </a>

        </div>
        <br>


    </div>
@endsection