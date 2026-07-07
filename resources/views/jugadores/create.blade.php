<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Jugador</title>
</head>
<body>

<h1>Registrar Jugador</h1>

<form action="{{ route('jugadores.store') }}" method="POST">
    @csrf

    <label>Nombre</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Edad</label><br>
    <input type="number" name="edad"><br><br>

    <label>Posición</label><br>
    <input type="text" name="posicion"><br><br>

    <label>Número</label><br>
    <input type="text" name="numero"><br><br>

    <button type="submit">Guardar</button>

</form>

<br>

<a href="{{ route('jugadores.index') }}">
    Volver
</a>

</body>
</html>