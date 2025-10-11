<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Personaje;
use App\Models\Skin;
use App\Models\Moneda;
use App\Models\Avatar;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Get all products (combines all product types)
     * GET /api/v1/productos
     */
    public function apiIndex(Request $request)
    {
        $query = collect();
        
        // Obtener todos los tipos de productos
        $personajes = Personaje::orderBy('fecha_publicacion', 'desc')->get();
        $skins = Skin::orderBy('fecha_publicacion', 'desc')->get();
        $monedas = Moneda::orderBy('fecha_publicacion', 'desc')->get();
        $avatares = Avatar::orderBy('fecha_publicacion', 'desc')->get();
        
        // Agregar tipo a cada producto
        $personajes->each(function($item) {
            $item->tipo_producto = 'personaje';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $skins->each(function($item) {
            $item->tipo_producto = 'skin';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $monedas->each(function($item) {
            $item->tipo_producto = 'moneda';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $avatares->each(function($item) {
            $item->tipo_producto = 'avatar';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        
        // Combinar todos los productos
        $productos = $personajes->concat($skins)->concat($monedas)->concat($avatares);
        
        // Filtrar por videojuego si se proporciona
        if ($request->has('videojuego')) {
            $productos = $productos->filter(function($producto) use ($request) {
                return strtolower($producto->videojuego) === strtolower($request->videojuego);
            });
        }
        
        // Filtrar por categoría si se proporciona
        if ($request->has('categoria')) {
            $productos = $productos->filter(function($producto) use ($request) {
                return strtolower($producto->categoria) === strtolower($request->categoria);
            });
        }
        
        // Filtrar solo ofertas si se solicita
        if ($request->has('ofertas') && $request->ofertas == 'true') {
            $productos = $productos->filter(function($producto) {
                return $producto->es_oferta == true;
            });
        }
        
        // Búsqueda por nombre
        if ($request->has('search')) {
            $searchTerm = strtolower($request->search);
            $productos = $productos->filter(function($producto) use ($searchTerm) {
                return str_contains(strtolower($producto->nombre), $searchTerm) ||
                       str_contains(strtolower($producto->descripcion ?? ''), $searchTerm);
            });
        }
        
        // Ordenar por fecha de publicación
        $productos = $productos->sortByDesc('fecha_publicacion')->values();
        
        return response()->json($productos);
    }
    
    /**
     * Get products by game
     * GET /api/v1/productos/juego/{juego}
     */
    public function apiByGame($juego)
    {
        // Cache key para mejorar rendimiento
        $cacheKey = "productos_juego_" . md5(strtolower($juego));
        
        // Intentar obtener desde cache primero
        $productos = \Cache::remember($cacheKey, 300, function() use ($juego) { // 5 minutos de cache
            \Log::info("Buscando productos para juego: {$juego}");
            
            // Usar query builder directo para evitar problemas con clase abstracta
            $productos = \DB::table('productos')
                ->select(['id', 'nombre', 'descripcion', 'precio', 'precio_oferta', 'es_oferta', 
                         'rareza', 'etiqueta', 'categoria', 'videojuego', 'imagen_path', 'fecha_publicacion', 'tipo'])
                ->where('videojuego', 'ILIKE', "%{$juego}%")
                ->orderBy('fecha_publicacion', 'desc')
                ->limit(200) // Límite total para evitar sobrecargas
                ->get()
                ->map(function($item) {
                    $item->tipo_producto = $item->tipo;
                    $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
                    return $item;
                });
            
            // Agrupar por tipo para logs
            $tipos = $productos->groupBy('tipo');
            $contadores = $tipos->map->count();
            
            \Log::info("Resultados - " . $contadores->map(function($count, $tipo) {
                return ucfirst($tipo) . "s: {$count}";
            })->implode(', '));
            
            return $productos;
        });
        
        return response()->json($productos);
    }
    
    /**
     * Get Disney products specifically (optimized)
     * GET /api/v1/productos/disney
     */
    public function apiDisneyProducts()
    {
        // Cache key para productos Disney
        $cacheKey = "productos_disney_" . date('Y-m-d-H'); // Cache por hora
        
        $productos = \Cache::remember($cacheKey, 3600, function() { // 1 hora de cache
            \Log::info("Buscando productos Disney optimizado");
            
            // Términos Disney para buscar
            $disneyTerms = [
                'disney', 'infinity', 'kingdom hearts', 'epic mickey', 'increíbles', 'increibles',
                'moana', 'frozen', 'mickey', 'toy story', 'pixar', 'enredados', 'rapunzel',
                'bella', 'cenicienta', 'ariel'
            ];
            
            // Una sola consulta optimizada usando Query Builder directo
            $query = \DB::table('productos')
                ->select(['id', 'nombre', 'descripcion', 'precio', 'precio_oferta', 'es_oferta', 
                         'rareza', 'etiqueta', 'categoria', 'videojuego', 'imagen_path', 'fecha_publicacion', 'tipo']);
            
            // Agregar condiciones OR para todos los términos Disney
            $query->where(function($q) use ($disneyTerms) {
                foreach ($disneyTerms as $term) {
                    $q->orWhere('videojuego', 'ILIKE', "%{$term}%")
                      ->orWhere('nombre', 'ILIKE', "%{$term}%")
                      ->orWhere('descripcion', 'ILIKE', "%{$term}%");
                }
            });
            
            $productos = $query->orderBy('fecha_publicacion', 'desc')
                ->limit(200) // Limitar resultados totales
                ->get()
                ->unique('id') // Eliminar duplicados por ID
                ->map(function($item) {
                    $item->tipo_producto = $item->tipo;
                    $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
                    return $item;
                })
                ->values(); // Reindexar después de unique
            
            \Log::info("Productos Disney encontrados: {$productos->count()}");
            
            return $productos;
        });
        
        return response()->json($productos);
    }
    
    /**
     * Get featured/destacados products
     * GET /api/v1/productos/destacados
     */
    public function apiDestacados()
    {
        // ILIKE es case-insensitive en PostgreSQL
        $personajes = Personaje::where('rareza', 'ILIKE', 'legendario')
            ->orderBy('fecha_publicacion', 'desc')
            ->take(4)
            ->get();
        $skins = Skin::where('rareza', 'ILIKE', 'legendario')
            ->orderBy('fecha_publicacion', 'desc')
            ->take(4)
            ->get();
        
        $personajes->each(function($item) {
            $item->tipo_producto = 'personaje';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $skins->each(function($item) {
            $item->tipo_producto = 'skin';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        
        $productos = $personajes->concat($skins)->shuffle()->take(8);
        
        return response()->json($productos);
    }
    
    /**
     * Get daily deals/ofertas diarias
     * GET /api/v1/productos/ofertas-diarias
     */
    public function apiOfertasDiarias()
    {
        $personajes = Personaje::where('es_oferta', true)
            ->orderBy('fecha_publicacion', 'desc')
            ->take(4)
            ->get();
        $skins = Skin::where('es_oferta', true)
            ->orderBy('fecha_publicacion', 'desc')
            ->take(4)
            ->get();
        
        $personajes->each(function($item) {
            $item->tipo_producto = 'personaje';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $skins->each(function($item) {
            $item->tipo_producto = 'skin';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        
        $productos = $personajes->concat($skins);
        
        return response()->json($productos);
    }
    
    /**
     * Search products
     * GET /api/v1/productos/buscar?q=termino
     */
    public function apiSearch(Request $request)
    {
        $query = $request->input('q', '');
        
        if (empty($query)) {
            return response()->json([]);
        }
        
        // ILIKE es case-insensitive en PostgreSQL
        $personajes = Personaje::where('nombre', 'ILIKE', "%{$query}%")
            ->orWhere('descripcion', 'ILIKE', "%{$query}%")
            ->orWhere('categoria', 'ILIKE', "%{$query}%")
            ->get();
            
        $skins = Skin::where('nombre', 'ILIKE', "%{$query}%")
            ->orWhere('descripcion', 'ILIKE', "%{$query}%")
            ->orWhere('categoria', 'ILIKE', "%{$query}%")
            ->get();
            
        $monedas = Moneda::where('nombre', 'ILIKE', "%{$query}%")
            ->orWhere('descripcion', 'ILIKE', "%{$query}%")
            ->get();
            
        $avatares = Avatar::where('nombre', 'ILIKE', "%{$query}%")
            ->orWhere('descripcion', 'ILIKE', "%{$query}%")
            ->get();
        
        $personajes->each(function($item) {
            $item->tipo_producto = 'personaje';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $skins->each(function($item) {
            $item->tipo_producto = 'skin';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $monedas->each(function($item) {
            $item->tipo_producto = 'moneda';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        $avatares->each(function($item) {
            $item->tipo_producto = 'avatar';
            $item->imagen_url = $item->imagen_path ? url($item->imagen_path) : null;
        });
        
        $productos = $personajes->concat($skins)->concat($monedas)->concat($avatares);
        
        return response()->json($productos);
    }
}
