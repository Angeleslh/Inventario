@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h1>Lista de categorías</h1>
        </div>
        <div class="card-body">
            <a href="{{ route('categorias.create') }}" type="button" class="btn btn-primary">Agregar categoría</a>
            <table class="table table-striped table-hover">
                <thead>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>View</th>
                    <th>Edit</th>
                    <th>Del</th>
                </thead>
                <tbody>
                    @foreach ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->PK_ID_categoria }}</td>
                        <td>{{ $categoria->Nombre }}</td>
                        <td>{{ $categoria->Descripcion }}</td>
                        <td>
                            <a href="{{ route('categorias.show', $categoria->PK_ID_categoria) }}" type="button" class="btn btn-info">View</a>
                        </td>
                        <td>
                            <a href="{{ route('categorias.edit', $categoria->PK_ID_categoria) }}" type="button" class="btn btn-warning">Edit</a>
                        </td>
                        <td>
                            <form action="{{ route('categorias.destroy', $categoria->PK_ID_categoria) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">DEL</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">Derechos reservados</div>
    </div>
</div>
@endsection