@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h1>Lista de materiales</h1>
        </div>
        <div class="card-body">
            <a href="{{ route('materiales.create') }}" type="button" class="btn btn-primary">Agregar material</a>
            <table class="table table-striped table-hover">
                <thead>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>View</th>
                    <th>Edit</th>
                    <th>Del</th>
                </thead>
                <tbody>
                    @foreach ($materiales as $material)
                    <tr>
                        <td>{{ $material->id }}</td>
                        <td>{{ $material->nombre }}</td>
                        <td>{{ $material->descripcion }}</td>
                        <td>{{ $material->tipo }}</td>
                        <td>
                            <a href="{{ route('materiales.show', $material->id) }}" type="button" class="btn btn-info">View</a>
                        </td>
                        <td>
                            <a href="{{ route('materiales.edit', $material->id) }}" type="button" class="btn btn-warning">Edit</a>
                        </td>
                        <td>
                            <form action="{{ route('materiales.destroy', $material->id) }}" method="POST">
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