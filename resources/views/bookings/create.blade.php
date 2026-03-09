@extends('layouts.app')

@section('content')

<h1>Crear Reserva</h1>

<form>

<label>Cancha</label>
<input type="text">

<br><br>

<label>Fecha</label>
<input type="date">

<br><br>

<label>Hora</label>
<input type="time">

<br><br>

<label>Cliente</label>
<input type="text">

<br><br>

<button>Guardar</button>

</form>

@endsection