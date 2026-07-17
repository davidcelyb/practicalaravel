@extends('layouts.app')

@section('contenido')
    <h2>Oferta de programas</h2>
    <p>Descubre nuestra amplia selección de programas educativos diseñados para satisfacer tus necesidades y objetivos.
    </p>

    <h1>Listado de programas</h1>

    @forelse ($programas as $dato)
        <p>{{ $dato['nombre'] }}</p>
    @empty
        <p>No hay programas disponibles en este momento.</p>
    @endforelse

    </div>
@endsection