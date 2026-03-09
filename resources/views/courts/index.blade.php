@extends('layouts.app')

@section('content')

<h1>Lista de Canchas</h1>

<ul>
@foreach($canchas as $cancha)

<li>
<a href="{{ route('courts.show', ['id' => $cancha['id']]) }}">
{{ $cancha['nombre'] }} - {{ $cancha['tipo'] }}
</a>
</li>

@endforeach
</ul>

@endsection