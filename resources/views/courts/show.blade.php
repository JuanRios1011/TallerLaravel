@extends('layouts.app')

@section('content')

<h1>Detalle Cancha</h1>

<p>Nombre: {{ $cancha['nombre'] }}</p>
<p>Tipo: {{ $cancha['tipo'] }}</p>
<p>Precio Hora: {{ $cancha['precioHora'] }}</p>

@endsection