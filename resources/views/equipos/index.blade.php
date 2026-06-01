<x-app-layout>
    <x-slot name="header">
        <h2></h2>Listado de Equipos
    </h2>
    </x-slot>

    <div style="padding: 20px;">
        @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
        @endif

        <button type="submit" onclick="window.location.href='{{ route('equipos.create') }}'">Registrar equipo</button>

        <table border="1"cellpadding="8" cellspacing=¨0¨ style="margin-top: 20px; width: 100%;">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Número de Serie</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->modelo }}</td>
                    <td>{{ $equipo->numero_serie }}</td>
                    <td>{{ $equipo->estado }}</td>
                    <>
                        <a href="{{ route('equipos.show', $equipo) }}">Ver</a>
                        <a href="{{ route('equipos.edit', $equipo) }}">Editar</a>
                        <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Eliminar este equipo?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    <div style="margin-top: 20px;">
        {{ $equipos->links() }}
    </div>
</div>
</x-app-layout>