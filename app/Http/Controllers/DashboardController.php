<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personaje;
use App\Models\Moneda;
use App\Models\Skin;
use App\Models\Avatar;
use App\Http\Controllers\Admin\Traits\HasAdvancedFilters;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use HasAdvancedFilters;

    /**
     * Get the model class for this controller
     */
    protected function getModelClass(): string
    {
        return \App\Models\Producto::class;
    }

    public function index(Request $request)
    {
        // Basic stats
        $stats = $this->getBasicStats();
        
        // Advanced analytics
        $analytics = $this->getAdvancedAnalytics($request);
        
        // Recent products with filters
        $recentProducts = $this->getRecentProducts($request);
        
        // Filter configuration for dashboard
        $filterConfig = $this->getDashboardFilterConfig();
        
        return view('admin.dashboard', compact('stats', 'analytics', 'recentProducts') + $filterConfig + [
            'totalResults' => $recentProducts->total(),
            'currentFilters' => $request->all(),
            'route' => route('admin.dashboard')
        ]);
    }

    private function getBasicStats(): array
    {
        return [
            'personajes' => Personaje::count(),
            'monedas' => Moneda::count(),
            'skins' => Skin::count(),
            'avatares' => Avatar::count(),
            'total_productos' => DB::table('productos')->count(),
            'ofertas_activas' => DB::table('productos')->where('es_oferta', true)->count(),
            'valor_total_inventario' => DB::table('productos')->sum('precio'),
            'productos_esta_semana' => DB::table('productos')
                ->where('created_at', '>=', Carbon::now()->startOfWeek())
                ->count()
        ];
    }

    private function getAdvancedAnalytics(Request $request): array
    {
        $period = $request->get('analytics_period', '30'); // días
        $startDate = Carbon::now()->subDays($period);

        return [
            // Productos por rareza
            'por_rareza' => DB::table('productos')
                ->select('rareza', DB::raw('count(*) as total'))
                ->groupBy('rareza')
                ->get()
                ->keyBy('rareza'),
            
            // Productos por videojuego
            'por_videojuego' => DB::table('productos')
                ->select('videojuego', DB::raw('count(*) as total'))
                ->whereNotNull('videojuego')
                ->groupBy('videojuego')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
            
            // Productos por tipo
            'por_tipo' => DB::table('productos')
                ->select('tipo', DB::raw('count(*) as total'))
                ->groupBy('tipo')
                ->get()
                ->keyBy('tipo'),
            
            // Evolución de productos por día
            'productos_por_dia' => DB::table('productos')
                ->select(DB::raw('DATE(created_at) as fecha'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', $startDate)
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('fecha')
                ->get(),
            
            // Precios promedio por categoría
            'precios_promedio' => DB::table('productos')
                ->select('tipo', 
                    DB::raw('AVG(precio) as promedio'), 
                    DB::raw('MIN(precio) as minimo'), 
                    DB::raw('MAX(precio) as maximo'),
                    DB::raw('COUNT(*) as total_productos')
                )
                ->groupBy('tipo')
                ->get()
                ->keyBy('tipo'),
            
            // Top productos más caros
            'mas_caros' => DB::table('productos')
                ->orderBy('precio', 'desc')
                ->limit(5)
                ->get(),
            
            // Análisis de ofertas
            'analisis_ofertas' => [
                'total_ofertas' => DB::table('productos')->where('es_oferta', true)->count(),
                'valor_ofertas' => DB::table('productos')->where('es_oferta', true)->sum('precio'),
                'descuento_promedio' => DB::table('productos')
                    ->where('es_oferta', true)
                    ->whereNotNull('precio_oferta')
                    ->select(DB::raw('AVG((precio - precio_oferta) / precio * 100) as descuento_promedio'))
                    ->first()->descuento_promedio ?? 0,
            ],
            
            // Distribución de precios
            'rangos_precios' => [
                'economicos' => DB::table('productos')->where('precio', '<', 50)->count(),
                'medios' => DB::table('productos')->whereBetween('precio', [50, 200])->count(),
                'premium' => DB::table('productos')->where('precio', '>', 200)->count(),
            ],
            
            // Productos más recientes por videojuego
            'recientes_por_juego' => DB::table('productos')
                ->select('videojuego', DB::raw('MAX(created_at) as ultima_fecha'), DB::raw('count(*) as total'))
                ->whereNotNull('videojuego')
                ->groupBy('videojuego')
                ->orderBy('ultima_fecha', 'desc')
                ->limit(5)
                ->get(),
                
            // Análisis de completitud de datos
            'calidad_datos' => [
                'con_imagen' => DB::table('productos')->whereNotNull('imagen_path')->count(),
                'con_descripcion' => DB::table('productos')->whereNotNull('descripcion')->count(),
                'con_videojuego' => DB::table('productos')->whereNotNull('videojuego')->count(),
                'con_rareza' => DB::table('productos')->whereNotNull('rareza')->count(),
                'completos' => DB::table('productos')
                    ->whereNotNull('imagen_path')
                    ->whereNotNull('descripcion')
                    ->whereNotNull('videojuego')
                    ->whereNotNull('rareza')
                    ->count(),
            ],
        ];
    }

    private function getRecentProducts(Request $request)
    {
        $query = DB::table('productos');
        
        // Apply basic filters for dashboard
        if ($search = $request->get('search')) {
            $search = trim($search);
            if (strlen($search) >= 2) {
                $query->where(function ($q) use ($search) {
                    $q->whereRaw("LOWER(nombre) LIKE LOWER(?)", ["%{$search}%"])
                      ->orWhereRaw("LOWER(descripcion) LIKE LOWER(?)", ["%{$search}%"])
                      ->orWhereRaw("LOWER(videojuego) LIKE LOWER(?)", ["%{$search}%"]);
                });
            }
        }

        if ($type = $request->get('tipo')) {
            $query->where('tipo', $type);
        }

        if ($videojuego = $request->get('videojuego')) {
            $query->where('videojuego', $videojuego);
        }

        if ($rareza = $request->get('rareza')) {
            $query->where('rareza', $rareza);
        }

        // Apply sorting
        $sort = $request->get('sort', 'created_at:desc');
        if ($sort && strpos($sort, ':') !== false) {
            [$field, $direction] = explode(':', $sort);
            
            // Validar campos permitidos para seguridad
            $allowedFields = ['id', 'nombre', 'precio', 'created_at', 'updated_at', 'videojuego', 'rareza'];
            $allowedDirections = ['asc', 'desc'];
            
            if (in_array($field, $allowedFields) && in_array(strtolower($direction), $allowedDirections)) {
                $query->orderBy($field, $direction);
            } else {
                $query->orderBy('created_at', 'desc'); // fallback
            }
        } else {
            $query->orderBy('created_at', 'desc'); // fallback
        }

        $perPage = $request->get('per_page', 10);
        
        return $query->paginate($perPage)
                    ->withQueryString();
    }

    private function getDashboardFilterConfig(): array
    {
        return [
            'searchFields' => [
                'nombre' => 'Nombre',
                'descripcion' => 'Descripción',
                'videojuego' => 'Videojuego'
            ],
            'filters' => [
                [
                    'name' => 'tipo',
                    'label' => 'Tipo de Producto',
                    'type' => 'select',
                    'options' => $this->getTipoOptions()
                ],
                [
                    'name' => 'rareza',
                    'label' => 'Rareza',
                    'type' => 'select',
                    'options' => [
                        'comun' => 'Común',
                        'raro' => 'Raro',
                        'epico' => 'Épico',
                        'legendario' => 'Legendario',
                        'mitico' => 'Mítico'
                    ]
                ],
                [
                    'name' => 'videojuego',
                    'label' => 'Videojuego',
                    'type' => 'select',
                    'options' => $this->getVideojuegoOptionsFromDB()
                ],
                [
                    'name' => 'analytics_period',
                    'label' => 'Período Analytics',
                    'type' => 'select',
                    'options' => [
                        '7' => 'Última semana',
                        '30' => 'Último mes',
                        '90' => 'Últimos 3 meses',
                        '365' => 'Último año'
                    ]
                ]
            ],
            'sortOptions' => [
                'created_at:desc' => 'Más recientes',
                'created_at:asc' => 'Más antiguos',
                'nombre:asc' => 'Nombre A-Z',
                'nombre:desc' => 'Nombre Z-A',
                'precio:desc' => 'Precio mayor',
                'precio:asc' => 'Precio menor'
            ]
        ];
    }

    private function getTipoOptions(): array
    {
        return DB::table('productos')
            ->select('tipo')
            ->distinct()
            ->whereNotNull('tipo')
            ->pluck('tipo')
            ->mapWithKeys(fn($item) => [$item => ucfirst($item)])
            ->toArray();
    }

    private function getVideojuegoOptionsFromDB(): array
    {
        return DB::table('productos')
            ->select('videojuego')
            ->distinct()
            ->whereNotNull('videojuego')
            ->pluck('videojuego')
            ->mapWithKeys(fn($item) => [$item => ucfirst($item)])
            ->toArray();
    }
}
