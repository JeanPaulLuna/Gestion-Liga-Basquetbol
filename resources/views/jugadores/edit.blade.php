<!DOCTYPE html>
<html>
<head>
    <title>Editar Jugador</title>
</head>
<body>

<h1>Editar Jugador</h1>

<form action="{{ route('jugadores.update',$jugador->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Nombre</label><br>
    <input type="text" name="nombre" value="{{ $jugador->nombre }}"><br><br>

    <label>Edad</label><br>
    <input type="number" name="edad" value="{{ $jugador->edad }}"><br><br>

    <label>Posición</label><br>
    <input type="text" name="posicion" value="{{ $jugador->posicion }}"><br><br>

    <label>Número</label><br>
    <input type="text" name="numero" value="{{ $jugador->numero }}"><br><br>

    <button type="submit">
        Actualizar
    </button>

</form>

<br>

<a href="{{ route('jugadores.index') }}">
    Regresar
</a>

</body>
</html>