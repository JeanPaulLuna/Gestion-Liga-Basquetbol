<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="container mx-auto mt-10">

    <h1 class="text-3xl font-bold mb-6">
        Gestión de Equipos
    </h1>

    <a href="{{ route('equipos.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Nuevo Equipo
    </a>

    <table class="table-auto w-full mt-6 border">

        <thead class="bg-gray-300">

        <tr>

            <th class="border px-4 py-2">ID</th>

            <th class="border px-4 py-2">Nombre</th>

            <th class="border px-4 py-2">Entrenador</th>

            <th class="border px-4 py-2">Ciudad</th>

            <th class="border px-4 py-2">Acciones</th>

        </tr>

        </thead>

        <tbody>

        @forelse($equipos as $equipo)

            <tr>

                <td class="border px-4 py-2">
                    {{ $equipo->id }}
                </td>

                <td class="border px-4 py-2">
                    {{ $equipo->nombre }}
                </td>

                <td class="border px-4 py-2">
                    {{ $equipo->entrenador }}
                </td>

                <td class="border px-4 py-2">
                    {{ $equipo->ciudad }}
                </td>

                <td class="border px-4 py-2">

                    <a href="{{ route('equipos.edit',$equipo) }}"
                       class="text-blue-600">
                        Editar
                    </a>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="5" class="text-center p-4">
                    No existen equipos registrados.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>