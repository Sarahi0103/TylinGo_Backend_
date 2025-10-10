<?php

namespace App\Http\Controllers;

use App\Models\Skin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkinController extends Controller
{
    public function index()
    {
        $skins = Skin::orderBy('fecha_publicacion', 'desc')->paginate(20);
        return view('admin.skins.index', compact('skins'));
    }

    public function create()
    {
        return view('admin.skins.create');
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

        Skin::create($validated);

        return redirect()->route('admin.skins.index')
            ->with('success', 'Skin creado exitosamente.');
    }

    public function edit(Skin $skin)
    {
        return view('admin.skins.edit', compact('skin'));
    }

    public function update(Request $request, Skin $skin)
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
            if ($skin->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $skin->imagen_path));
            }
            $path = $request->file('imagen')->store('productos', 'public');
            $validated['imagen_path'] = '/storage/' . $path;
        }

        $validated['es_oferta'] = $request->has('es_oferta');

        $skin->update($validated);

        return redirect()->route('admin.skins.index')
            ->with('success', 'Skin actualizado exitosamente.');
    }

    public function destroy(Skin $skin)
    {
        if ($skin->imagen_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $skin->imagen_path));
        }

        $skin->delete();

        return redirect()->route('admin.skins.index')
            ->with('success', 'Skin eliminado exitosamente.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->input('ids'));
        
        $skins = Skin::whereIn('id', $ids)->get();
        
        foreach ($skins as $skin) {
            if ($skin->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $skin->imagen_path));
            }
            $skin->delete();
        }

        return redirect()->route('admin.skins.index')
            ->with('success', count($ids) . ' skin(s) eliminado(s) exitosamente.');
    }

    // API Methods
    public function apiIndex()
    {
        $skins = Skin::orderBy('fecha_publicacion', 'desc')->get();
        return response()->json($skins);
    }

    public function apiShow(Skin $skin)
    {
        return response()->json($skin);
    }
}
