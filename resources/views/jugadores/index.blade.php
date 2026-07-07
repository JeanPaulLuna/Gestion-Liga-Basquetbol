<!DOCTYPE html>
<html>
<head>
    <title>Jugadores</title>
</head>
<body>

<h1>Lista de Jugadores</h1>

<a href="{{ route('jugadores.create') }}">
    Nuevo Jugador
</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Posición</th>
        <th>Número</th>
        <th>Acciones</th>
    </tr>

@foreach($jugadores as $jugador)
<tr>
    <td>{{ $jugador->id }}</td>
    <td>{{ $jugador->nombre }}</td>
    <td>{{ $jugador->edad }}</td>
    <td>{{ $jugador->posicion }}</td>
    <td>{{ $jugador->numero }}</td>
    <td>

        <a href="{{ route('jugadores.edit',$jugador->id) }}">
            Editar
        </a>

        <form action="{{ route('jugadores.destroy',$jugador->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>

    </td>
</tr>
@endforeach

</table>

</body>
</html>