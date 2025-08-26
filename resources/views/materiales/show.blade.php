@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h1>Detalle de Material</h1>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="nombreFormControl" class="form-label">Nombre</label>
                <input type="text" class="form-control-plaintext form-control-lg" id="nombreFormControl" name="nombreFormControl" value="{{ $material->nombre }}" readonly>
            </div>
            <div class="mb-3">
                <label for="descripcionFormControl" class="form-label">Descripción</label>
                <input type="text" class="form-control-plaintext form-control-lg" id="descripcionFormControl" name="descripcionFormControl" value="{{ $material->descripcion }}" readonly>
            </div>
            <div class="mb-3">
                <label for="tipoFormControl" class="form-label">Tipo</label>
                <input type="text" class="form-control-plaintext form-control-lg" id="tipoFormControl" name="tipoFormControl" value="{{ $material->tipo }}" readonly>
            </div>
            <a href="{{ route('materiales.index') }}" type="button" class="btn btn-secondary">Lista de materiales</a>
        </div>
        <div class="card-footer">
            <p>Derechos reservados</p>
        </div>
    </div>
</div>
@endsection