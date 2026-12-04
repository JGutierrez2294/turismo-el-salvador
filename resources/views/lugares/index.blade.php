@extends('layouts.app')

@section('title', 'Catálogo de Lugares Turísticos de El Salvador')

@section('content')
    <section class="card">
        <form method="GET" action="{{ route('lugares.index') }}" class="filters">
            <div class="field">
                <label for="buscar">Buscar destino o departamento</label>
                <input type="text" id="buscar" name="buscar" value="{{ $buscar }}" placeholder="Ej. Santa Ana, Tunco...">
            </div>

            <div class="field">
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat }}" @selected($categoria === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn">Filtrar</button>
                <a href="{{ route('lugares.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </section>

    <section class="grid">
        @forelse ($lugares as $lugar)
            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge">{{ $lugar['categoria'] }}</span>
                    <h2 style="font-size: 1.15rem; margin-bottom: 0.4rem;">{{ $lugar['titulo'] }}</h2>
                    <p class="meta"><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>
                    <p class="meta"><strong>Precio nacional:</strong> {{ $lugar['precio_nacional'] }}</p>
                    <p style="font-size: 0.92rem; color: #374151; margin: 0.75rem 0 1rem;">
                        {{ \Illuminate\Support\Str::limit($lugar['descripcion'], 120) }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('lugares.show', $lugar['slug']) }}" class="btn">Ver detalle</a>
                </div>
            </article>
        @empty
            <div class="card" style="grid-column: 1 / -1; text-align: center;">
                <p>No se encontraron lugares turísticos con ese criterio de búsqueda.</p>
            </div>
        @endforelse
    </section>

    <section class="card" style="margin-top: 2rem;" id="contacto">
        <h2 style="font-size: 1.25rem; margin-bottom: 0.35rem;">¿Deseas más información sobre algún destino?</h2>
        <p class="meta" style="margin-bottom: 1.2rem;">Envíanos tu consulta y la registraremos en nuestro sistema.</p>

        <form method="POST" action="{{ route('contacto.store') }}">
            @csrf
            <div class="field">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            </div>

            <div class="field">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
            </div>

            <div class="field">
                <label for="lugar_interes">Destino de interés</label>
                <select id="lugar_interes" name="lugar_interes" required>
                    <option value="">Selecciona un lugar turístico</option>
                    @foreach (\App\Models\Lugar::all() as $item)
                        <option value="{{ $item['titulo'] }}" @selected(old('lugar_interes') === $item['titulo'])>
                            {{ $item['titulo'] }} ({{ $item['departamento'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="mensaje">Mensaje o consulta</label>
                <textarea id="mensaje" name="mensaje" rows="4" required placeholder="Ej. Horarios de transporte, tours guiados, recomendaciones...">{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit" class="btn">Enviar solicitud</button>
        </form>
    </section>
@endsection
