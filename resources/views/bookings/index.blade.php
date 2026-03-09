@extends('layouts.app')

@section('content')

<h1>Reservas</h1>

<ul>

@foreach($reservas as $reserva)

<li>
<a href="{{ route('bookings.show', ['id' => $reserva['id']]) }}">
Reserva {{ $reserva['id'] }} - {{ $reserva['cliente'] }}
</a>
</li>

@endforeach

</ul>

@endsection