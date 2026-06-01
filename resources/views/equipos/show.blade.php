<x-app-layout>
    <x-slot name="header">
        <h2>Detalle del Equipo </h2>
    </x-slot>
    <div style="padding: 20px"></div>
    <p>  <strong>Nombre:</strong> {{$equipo->nombre}}</p>
    <p>  <strong>Marca:</strong> {{$equipo->marca}}</p>
    <p>  <strong>Modelo:</strong> {{$equipo->modelo}}</p>
    <p>  <strong>Número de serie:</strong> {{$equipo->numero_serie }}</p>
        <p>  <strong>Estado:</strong> {{$equipo->estado}}</p>
            <p>  <strong>Observaciones:</strong> {{$equipo->Observaciones}}</p>
                <a href="{{route('eqwuipos.index')}}">Regresar</a>
                <a href="{{route('equipos.edit', $equipo)}}">Editar</a>
            </div>
    </x-app-layout>