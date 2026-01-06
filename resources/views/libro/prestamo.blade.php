
@extends('adminlte::page')


@section('content')
<h1>Préstamo</h1>
<h2>TITULO LIBRO: {{ $libro[0]->titulo }}</h2>
<h3>GESTION: {{ $libro[0]->gestion }}</h3>

<form action="/libro/{{ $libro[0]->id}}/prestar" method="post">
    @csrf
    <select name="usuario_id" id="">
        @foreach($usuarios as $user)
        <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <input type="submit" value="Prestar">


</form>

@stop
