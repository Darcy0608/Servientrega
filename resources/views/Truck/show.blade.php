@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                {{ $truck['Placa'] }}
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">ID</label>
                    <div class="form-control">
                        {{ $truck['id'] }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                        <label class="fw-bold">Camionero ID</label>
                        <div class="form-control">
                            {{ $truck['truker_id'] }}
                        </div>
                    </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Placa</label>
                <div class="form-control">
                    {{ $truck['placa'] }}
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Cilindrada</label>
                <div class="form-control">
                    {{ $truck['cilindrada'] }}
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Modelo</label>
                <div class="form-control">
                    {{ $truck['modelo'] }}
                </div>
            </div>

            <hr>

            <div class="row">

                <div class="col-md-6">
                    <label class="fw-bold">Fecha de creación</label>
                    <div class="form-control">
                        {{ \Carbon\Carbon::parse($truck['created_at'])->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="fw-bold">Última actualización</label>
                    <div class="form-control">
                        {{ \Carbon\Carbon::parse($truck['updated_at'])->format('d/m/Y H:i') }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="d-flex justify-content-end mt-4">

        <a href="{{ route('truck.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver
        </a>

    </div>

</div>
@endsection