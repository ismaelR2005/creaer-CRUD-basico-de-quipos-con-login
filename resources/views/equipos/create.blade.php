<x-app-layout>
    <x-slot name="header">
        <h2>Registrar Equipo</h2>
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

        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf
            <label> Nombre:</label><br>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required><br><br>

            <label> Marca:</label><br>
            <input type="text" name="marca" value="{{ old('marca') }}" required><br><br>

            <label> Model:</label><br>
            <input type="text" name="modelo" value="{{ old('modelo') }}" required><br><br>

            <label> Número de Serie:</label><br>
            <input type="text" name="numero_serie" value="{{ old('numero_serie')}}"><br><br>

            <label> Estado:</label><br>
            <select name="estado">
                <option value="Disponible">Disponible</option>
                <option value="Asignado">Asignado</option>
                <option value="mantenimiento">mantenimiento</option>
                <option value="Baja">Baja</option>
            </select><br><br>
            <label> Observaciones:</label><br>
            <textarea name="observaciones">{{ old('observaciones') }}</textarea><br><br>

            <button type="submit">Guardar</button>
            <a href="{{ route('equipos.index') }}">Cancelar</a>
        </form>
    </div>
</x-app-layout>