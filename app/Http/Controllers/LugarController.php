<?php

namespace App\Http\Controllers;

use App\Models\Lugar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LugarController extends Controller
{
    public function index(Request $request): View
    {
        $categoria = $request->query('categoria');
        $buscar = $request->query('buscar');

        $lugares = Lugar::filter($categoria, $buscar);
        $categorias = Lugar::categories();

        return view('lugares.index', compact('lugares', 'categorias', 'categoria', 'buscar'));
    }

    public function show(string $slug): View
    {
        $lugar = Lugar::findBySlug($slug);

        if (!$lugar) {
            abort(404, 'Lugar turístico no encontrado');
        }

        return view('lugares.show', compact('lugar'));
    }

    public function contact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:100'],
            'correo' => ['required', 'email', 'max:120'],
            'lugar_interes' => ['required', 'string', 'max:120'],
            'mensaje' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'nombre.required' => 'Por favor escribe tu nombre completo.',
            'correo.required' => 'Ingresa un correo electrónico válido.',
            'correo.email' => 'El formato del correo electrónico no es válido.',
            'lugar_interes.required' => 'Selecciona un destino de interés.',
            'mensaje.required' => 'Escribe tu consulta (mínimo 10 caracteres).',
            'mensaje.min' => 'Tu consulta debe tener al menos 10 caracteres.',
        ]);

        Lugar::saveContact($validated);

        return back()->with('success', '¡Gracias, ' . $validated['nombre'] . '! Recibimos tu solicitud de información sobre ' . $validated['lugar_interes'] . '.');
    }
}