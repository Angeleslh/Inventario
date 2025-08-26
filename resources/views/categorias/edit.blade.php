@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h1>Mantto categorías</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('categorias.update', $categoria->PK_ID_categoria) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nombreFormControl" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombreFormControl" name="nombreFormControl" value="{{ $categoria->Nombre }}">
                </div>
                <div class="mb-3">
                    <label for="descripcionFormControl" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="descripcionFormControl" name="descripcionFormControl" value="{{ $categoria->Descripcion }}">
                </div>
                <button type="submit" class="btn btn-primary">Actualizar categoría</button>
            </form>
        </div>
        <div class="card-footer">
            <p>Derechos reservados</p>
        </div>
    </div>
</div>
@endsection