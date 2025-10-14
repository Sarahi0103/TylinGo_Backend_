<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use App\Http\Controllers\Admin\Traits\HasAdvancedFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonajeController extends Controller
{
    use HasAdvancedFilters;

    /**
     * Get the model class for this controller
     */
    protected function getModelClass(): string
    {
        return Personaje::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Personaje::query();
        
        // Apply advanced filters
        $config = $this->getQueryConfig();
        $this->applyFilters($query, $request, $config);
        
        $perPage = $request->get('per_page', 15);
        $personajes = $query->paginate($perPage)->withQueryString();
        
        // Get filter configuration for the view
        $filterConfig = $this->getFilterConfig();
        
        return view('admin.personajes.index', compact('personajes') + $filterConfig + [
            'totalResults' => $personajes->total(),
            'currentFilters' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.personajes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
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

        Personaje::create($validated);

        return redirect()->route('admin.personajes.index')
            ->with('success', 'Personaje creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personaje $personaje)
    {
        return view('admin.personajes.show', compact('personaje'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personaje $personaje)
    {
        return view('admin.personajes.edit', compact('personaje'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personaje $personaje)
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
            // Eliminar imagen anterior
            if ($personaje->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $personaje->imagen_path));
            }
            $path = $request->file('imagen')->store('productos', 'public');
            $validated['imagen_path'] = '/storage/' . $path;
        }

        $validated['es_oferta'] = $request->has('es_oferta');

        $personaje->update($validated);

        return redirect()->route('admin.personajes.index')
            ->with('success', 'Personaje actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personaje $personaje)
    {
        // Eliminar imagen
        if ($personaje->imagen_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $personaje->imagen_path));
        }

        $personaje->delete();

        return redirect()->route('admin.personajes.index')
            ->with('success', 'Personaje eliminado exitosamente.');
    }

    /**
     * Bulk delete personajes
     */
    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->input('ids'));
        
        $personajes = Personaje::whereIn('id', $ids)->get();
        
        foreach ($personajes as $personaje) {
            // Eliminar imagen
            if ($personaje->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $personaje->imagen_path));
            }
            $personaje->delete();
        }

        return redirect()->route('admin.personajes.index')
            ->with('success', count($ids) . ' personaje(s) eliminado(s) exitosamente.');
    }

    // API Methods
    public function apiIndex()
    {
        $personajes = Personaje::orderBy('fecha_publicacion', 'desc')->get();
        return response()->json($personajes);
    }

    public function apiShow(Personaje $personaje)
    {
        return response()->json($personaje);
    }
}
