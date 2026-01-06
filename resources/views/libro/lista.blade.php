@extends('adminlte::page')


@section('content')
<div class="card">

    <div class="card-body">
    <h1>Lista de Libros</h1>
<form action="/libro" method="post">
    @csrf
    <label for="titulo">Ingrese Titulo</label>
    <input type="text" name="titulo" class="form-control">
    <br>
    <label for="cant_pag">Ingrese Cant/Paginas</label>
    <input type="text" name="cant_pagina" class="form-control">
    <br>
    <label for="gestion">Ingrese Gestión</label>
    <input type="text" name="gestion" class="form-control">
    <br>
    <input type="submit" value="Guardar Libro" class="btn btn-primary">
</form>
<table class="table">
    <thead>
        <tr>
            <th>DISPONIBILIDAD</th>
            <th>TITULO</th>
            <th>Cant. Pag</th>
            <th>GESTIÓN</th>
            <th>PRESTADO POR</th>
            <th>ACCION</th>
        </tr>
    </thead>
    <tbody>
        @foreach($libros as $libro)
        <tr>
            <td>
                @if($libro->id)
                <span class="badge badge-secondary">
                        No Disponible
                </span>
                @else
                <span class="badge badge-success">
                        Disponible
                </span>
                @endif
            </td>
            <td>{{ $libro->titulo }}</td>
            <td>{{ $libro->cant_pagina }}</td>
            <td>{{ $libro->gestion }}</td>
            <td>{{ $libro->name }}</td>
            <td>
                @if(!$libro->id)
                <a href="/libro/{{ $libro->libro_id }}/prestar" class="btn btn-success">Prestar</a>
                @endif
            </td>
        </tr>
        @endforeach

    </tbody>
</table>

    </div>


</div>

@stop