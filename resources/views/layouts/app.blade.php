<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Canchas</title>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Inicio</a> |
    <a href="{{ route('courts.index') }}">Canchas</a> |
    <a href="{{ route('bookings.index') }}">Reservas</a> |
    <a href="{{ route('reports.monthly') }}">Reportes</a>
</nav>

<hr>

@yield('content')

</body>
</html>