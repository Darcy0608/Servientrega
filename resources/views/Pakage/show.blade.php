@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                {{ $pakage['Descripcion'] }}
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">ID</label>
                    <div class="form-control">
                        {{ $pakage['id'] }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                        <label class="fw-bold">User ID</label>
                        <div class="form-control">
                            {{ $pakage['user_id'] }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Trukers ID</label>
                        <div class="form-control">
                            {{ $pakage['truker_id'] }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Provincias ID</label>
                        <div class="form-control">
                            {{ $pakage['province_id'] }}
                        </div>
                    </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Direccion</label>
                <div class="form-control">
                    {{ $pakage['direccion'] }}
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Descripcion</label>
                <div class="form-control">
                    {{ $pakage['descripcion'] }}
                </div>
            </div>

            <hr>

            <div class="row">

                <div class="col-md-6">
                    <label class="fw-bold">Fecha de creación</label>
                    <div class="form-control">
                        {{ \Carbon\Carbon::parse($pakage['created_at'])->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="fw-bold">Última actualización</label>
                    <div class="form-control">
                        {{ \Carbon\Carbon::parse($pakage['updated_at'])->format('d/m/Y H:i') }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="d-flex justify-content-end mt-4">

        <a href="{{ route('pakage.index') }}" class="btn btn-success mb-3">
            <i class="bi bi-arrow-left"></i> Volver
        </a>

    </div>

</div>
@endsection