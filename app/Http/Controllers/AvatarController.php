<?php

namespace App\Http\Controllers;

use App\Models\Avatar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    public function index()
    {
        $avatares = Avatar::orderBy('fecha_publicacion', 'desc')->paginate(20);
        return view('admin.avatares.index', compact('avatares'));
    }

    public function create()
    {
        return view('admin.avatares.create');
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

        Avatar::create($validated);

        return redirect()->route('admin.avatares.index')
            ->with('success', 'Avatar creado exitosamente.');
    }

    public function edit(Avatar $avatar)
    {
        return view('admin.avatares.edit', compact('avatar'));
    }

    public function update(Request $request, Avatar $avatar)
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
            if ($avatar->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $avatar->imagen_path));
            }
            $path = $request->file('imagen')->store('productos', 'public');
            $validated['imagen_path'] = '/storage/' . $path;
        }

        $validated['es_oferta'] = $request->has('es_oferta');

        $avatar->update($validated);

        return redirect()->route('admin.avatares.index')
            ->with('success', 'Avatar actualizado exitosamente.');
    }

    public function destroy(Avatar $avatar)
    {
        if ($avatar->imagen_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $avatar->imagen_path));
        }

        $avatar->delete();

        return redirect()->route('admin.avatares.index')
            ->with('success', 'Avatar eliminado exitosamente.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->input('ids'));
        
        $avatares = Avatar::whereIn('id', $ids)->get();
        
        foreach ($avatares as $avatar) {
            if ($avatar->imagen_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $avatar->imagen_path));
            }
            $avatar->delete();
        }

        return redirect()->route('admin.avatares.index')
            ->with('success', count($ids) . ' avatar(es) eliminado(s) exitosamente.');
    }

    // API Methods
    public function apiIndex()
    {
        $avatares = Avatar::orderBy('fecha_publicacion', 'desc')->get();
        return response()->json($avatares);
    }

    public function apiShow(Avatar $avatar)
    {
        return response()->json($avatar);
    }
}
