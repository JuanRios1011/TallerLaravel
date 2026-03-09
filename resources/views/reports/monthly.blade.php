@extends('layouts.app')

@section('content')

<h1>Reporte mensual</h1>

@if(!$mes)

<p>Seleccione mes:</p>

<a href="{{ route('reports.monthly', 'enero') }}">Enero</a>
<a href="{{ route('reports.monthly', 'febrero') }}">Febrero</a>
<a href="{{ route('reports.monthly', 'marzo') }}">Marzo</a>

@else

<h2>Mes: {{ $mes }}</h2>

<p>Total reservas: {{ $resumen['totalReservas'] }}</p>
<p>Total ingresos: {{ $resumen['totalIngresos'] }}</p>

@endif

@endsection