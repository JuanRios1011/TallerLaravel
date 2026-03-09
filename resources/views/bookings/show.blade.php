@extends('layouts.app')

@section('content')

<h1>Detalle de Reserva</h1>

<p><strong>ID:</strong> {{ $reserva['id'] }}</p>

<p><strong>Cancha:</strong> {{ $reserva['cancha'] }}</p>

<p><strong>Fecha:</strong> {{ $reserva['fecha'] }}</p>

<p><strong>Hora:</strong> {{ $reserva['hora'] }}</p>

<p><strong>Cliente:</strong> {{ $reserva['cliente'] }}</p>

@endsection