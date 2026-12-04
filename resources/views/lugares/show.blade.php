@extends('layouts.app')

@section('title', $lugar['titulo'] . ' - Turismo El Salvador')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('lugares.index') }}" class="btn btn-secondary">← Volver al catálogo</a>
    </div>

    <article class="card">
        <span class="badge">{{ $lugar['categoria'] }}</span>
        <h2 style="font-size: 1.6rem; margin-bottom: 0.75rem;">{{ $lugar['titulo'] }}</h2>

        <p style="margin-bottom: 1.25rem; font-size: 1rem;">{{ $lugar['descripcion'] }}</p>

        <div class="grid" style="margin-top: 0; margin-bottom: 1.25rem;">
            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px;">
                <p class="meta"><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>
                <p class="meta"><strong>Ubicación:</strong> {{ $lugar['ubicacion'] }}</p>
                <p class="meta"><strong>Horario:</strong> {{ $lugar['horario'] }}</p>
            </div>
            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px;">
                <p class="meta"><strong>Precio nacionales:</strong> {{ $lugar['precio_nacional'] }}</p>
                <p class="meta"><strong>Precio extranjeros:</strong> {{ $lugar['precio_extranjero'] }}</p>
                <p class="meta"><strong>Recomendación:</strong> {{ $lugar['recomendacion'] }}</p>
            </div>
        </div>

        <h3 style="font-size: 1.05rem; margin-bottom: 0.5rem;">Actividades destacadas</h3>
        <ul style="margin-left: 1.25rem; color: #374151;">
            @foreach ($lugar['actividades'] as $actividad)
                <li>{{ $actividad }}</li>
            @endforeach
        </ul>
    </article>

    <section class="card" style="margin-top: 1.5rem;">
        <h3 style="font-size: 1.2rem; margin-bottom: 0.75rem;">Solicitar información sobre {{ $lugar['titulo'] }}</h3>

        <form method="POST" action="{{ route('contacto.store') }}">
            @csrf
            <input type="hidden" name="lugar_interes" value="{{ $lugar['titulo'] }}">

            <div class="field">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            </div>

            <div class="field">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
            </div>

            <div class="field">
                <label for="mensaje">Tu consulta</label>
                <textarea id="mensaje" name="mensaje" rows="3" required placeholder="Escribe qué información adicional necesitas...">{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit" class="btn">Enviar consulta</button>
        </form>
    </section>
@endsection
