<?php

namespace App\Http\Controllers;

use App\Models\Moneda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MonedaController extends Controller
{
    public function index()
    {
        $monedas = Moneda::orderBy('fecha_publicacion', 'desc')->paginate(20);
        return view('admin.monedas.index', compact('monedas'));
    }

    public function create()
    {
        return view('admin.monedas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'rareza' => 'nullable|string|in:comun,raro,epico,legendario',
            'etiqueta' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0',
            'es_oferta' => 'boolean',
            'categoria' => 'nullable|string',
            'videojuego' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('productos', 'public');
            $validated['imagen_path'] = '/storage/' . $path;
        }

        $validated['es_oferta'] = $request->has('es_oferta');

        Moneda::create($validated);

        return redirect()->route('admin.monedas.index')
            ->with('success', 'Moneda creada exitosamente.');
    }

    public function edit(Moneda $moneda)
    {
        return view('admin.monedas.edit', compact('moneda'));
    }

    public function update(Request $request, Moneda $moneda)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'rareza' => 'nullable|string|in:comun,raro,epico,legendario',
            'etiqueta' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0',
            'es_oferta' => 'boolean',
            'categoria' => 'nullable|string',
            'videojuego' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if ($request->hasFile('imagen')) {
            if ($moneda->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $moneda->imagen_path));
            }
            $path = $request->file('imagen')->store('productos', 'public');
            $validated['imagen_path'] = '/storage/' . $path;
        }

        $validated['es_oferta'] = $request->has('es_oferta');

        $moneda->update($validated);

        return redirect()->route('admin.monedas.index')
            ->with('success', 'Moneda actualizada exitosamente.');
    }

    public function destroy(Moneda $moneda)
    {
        if ($moneda->imagen_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $moneda->imagen_path));
        }

        $moneda->delete();

        return redirect()->route('admin.monedas.index')
            ->with('success', 'Moneda eliminada exitosamente.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->input('ids'));
        
        $monedas = Moneda::whereIn('id', $ids)->get();
        
        foreach ($monedas as $moneda) {
            if ($moneda->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $moneda->imagen_path));
            }
            $moneda->delete();
        }

        return redirect()->route('admin.monedas.index')
            ->with('success', count($ids) . ' moneda(s) eliminada(s) exitosamente.');
    }

    // API Methods
    public function apiIndex()
    {
        $monedas = Moneda::orderBy('fecha_publicacion', 'desc')->get();
        return response()->json($monedas);
    }

    public function apiShow(Moneda $moneda)
    {
        return response()->json($moneda);
    }
}
