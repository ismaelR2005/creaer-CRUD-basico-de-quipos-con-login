<x-app-layout>
    <x-slot name="header">
        <h2>Editar Equipo</h2>
    </x-slot>
    <div style="padding: 20px;">
        @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label> Nombre:</label><br>
            <input type="text" name="nombre" value="{{ old('nombre', $equipo->nombre) }}" required><br><br>

            <label> Marca:</label><br>
            <input type="text" name="marca" value="{{ old('marca', $equipo->marca) }}" required><br><br>

            <label> Model:</label><br>
            <input type="text" name="modelo" value="{{ old('modelo', $equipo->modelo) }}" required><br><br>

            <label> Número de Serie:</label><br>
            <input type="text" name="numero_serie" value="{{ old('numero_serie', $equipo->numero_serie) }}"><br><br>

            <label> Estado:</label><br>
            <select name="estado">
                <option value="Disponible" {{$equipo->estado=='Disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="Asignado" {{$equipo->estado=='Asignado' ? 'selected' : '' }}>Asignado</option>
                <option value="mantenimiento" {{$equipo->estado=='mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                <option value="Baja" {{$equipo->estado=='Baja' ? 'selected' : '' }}>Baja</option>
            </select><br><br>

            <label> Observaciones:</label><br>
            <textarea name="observaciones">{{ old('observaciones', $equipo->observaciones) }}</textarea><br><br>

            <button type="submit">Actualizar</button>
            <a href="{{ route('equipos.index') }}">Cancelar</a>
        </form>
    </div>
</x-app-layout>