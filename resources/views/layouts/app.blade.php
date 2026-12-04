<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Turismo El Salvador - Catálogo MVC')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; color: #1f2937; line-height: 1.6; }
        header { background: linear-gradient(135deg, #0b4f8a, #1d70b8); color: #fff; padding: 1.5rem 1rem; }
        .container { max-width: 1080px; margin: 0 auto; padding: 0 1rem; }
        header h1 { font-size: 1.6rem; }
        header a { color: #fff; text-decoration: none; }
        header p { opacity: 0.9; font-size: 0.95rem; margin-top: 0.25rem; }
        main { padding: 2rem 0; }
        .card { background: #fff; border-radius: 12px; padding: 1.4rem; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem; margin-top: 1.25rem; }
        .badge { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 0.78rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 999px; margin-bottom: 0.5rem; }
        .meta { font-size: 0.9rem; color: #4b5563; margin: 0.35rem 0; }
        .btn { display: inline-block; background: #0b4f8a; color: #fff; padding: 0.55rem 1rem; border-radius: 8px; text-decoration: none; border: none; cursor: pointer; font-size: 0.9rem; font-weight: 600; }
        .btn:hover { background: #083b68; }
        .btn-secondary { background: #e5e7eb; color: #1f2937; }
        .btn-secondary:hover { background: #d1d5db; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; padding: 0.9rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 0.9rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; }
        form .field { margin-bottom: 1rem; }
        form label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem; }
        form input, form select, form textarea { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; font-family: inherit; }
        .filters { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: end; }
        .filters .field { flex: 1; min-width: 180px; margin-bottom: 0; }
        footer { text-align: center; padding: 1.5rem 1rem; color: #6b7280; font-size: 0.85rem; margin-top: 2rem; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="{{ route('lugares.index') }}">Descubre El Salvador</a></h1>
            <p>Catálogo turístico implementado con el patrón MVC en Laravel y almacenamiento JSON</p>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los siguientes campos:</strong>
                <ul style="margin-left: 1.25rem; margin-top: 0.35rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        Proyecto académico Laravel MVC · Datos desde JSON · {{ date('Y') }}
    </footer>
</body>
</html>
