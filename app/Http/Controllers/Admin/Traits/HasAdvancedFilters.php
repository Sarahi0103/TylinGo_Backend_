<?php

namespace App\Http\Controllers\Admin\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait HasAdvancedFilters
{
    /**
     * Apply advanced filters to a query builder
     */
    protected function applyFilters(Builder $query, Request $request, array $config = [])
    {
        // Global search across multiple fields
        if ($search = $request->get('search')) {
            $search = trim($search); // Limpiar espacios
            if (strlen($search) >= 2) { // Mínimo 2 caracteres
                $searchFields = $config['searchFields'] ?? ['nombre', 'descripcion'];
                $query->where(function ($q) use ($search, $searchFields) {
                    foreach ($searchFields as $field) {
                        // Búsqueda LIKE case-insensitive para coincidencias parciales
                        $q->orWhereRaw("LOWER({$field}) LIKE LOWER(?)", ["%{$search}%"]);
                    }
                    
                    // También buscar en campos relacionados si existen
                    if (in_array('videojuego', $searchFields)) {
                        $q->orWhereRaw("LOWER(videojuego) LIKE LOWER(?)", ["%{$search}%"]);
                    }
                    if (in_array('categoria', $searchFields)) {
                        $q->orWhereRaw("LOWER(categoria) LIKE LOWER(?)", ["%{$search}%"]);
                    }
                    if (in_array('etiqueta', $searchFields)) {
                        $q->orWhereRaw("LOWER(etiqueta) LIKE LOWER(?)", ["%{$search}%"]);
                    }
                });
            }
        }

        // Field-specific searches
        $fieldSearches = $config['fieldSearches'] ?? [];
        foreach ($fieldSearches as $field) {
            if ($value = $request->get("field_{$field}")) {
                $value = trim($value); // Limpiar espacios
                if (strlen($value) >= 1) { // Permitir 1 carácter para field searches
                    // Búsqueda case-insensitive
                    $query->whereRaw("LOWER({$field}) LIKE LOWER(?)", ["%{$value}%"]);
                }
            }
        }

        // Exact match filters
        $exactFilters = $config['exactFilters'] ?? [];
        foreach ($exactFilters as $field) {
            if ($value = $request->get($field)) {
                $query->where($field, $value);
            }
        }

        // Boolean filters
        $booleanFilters = $config['booleanFilters'] ?? [];
        foreach ($booleanFilters as $field) {
            $value = $request->get($field);
            if ($value !== null && $value !== '') {
                $query->where($field, (bool) $value);
            }
        }

        // Range filters (numbers)
        $rangeFilters = $config['rangeFilters'] ?? [];
        foreach ($rangeFilters as $field) {
            if ($min = $request->get("{$field}_min")) {
                $query->where($field, '>=', $min);
            }
            if ($max = $request->get("{$field}_max")) {
                $query->where($field, '<=', $max);
            }
        }

        // Date range filters
        $dateRangeFilters = $config['dateRangeFilters'] ?? [];
        foreach ($dateRangeFilters as $field) {
            if ($from = $request->get("{$field}_from")) {
                $query->whereDate($field, '>=', $from);
            }
            if ($to = $request->get("{$field}_to")) {
                $query->whereDate($field, '<=', $to);
            }
        }

        // Custom filters with callbacks
        $customFilters = $config['customFilters'] ?? [];
        foreach ($customFilters as $filterName => $callback) {
            if ($value = $request->get($filterName)) {
                $callback($query, $value);
            }
        }

        // Apply sorting
        $this->applySorting($query, $request, $config);

        return $query;
    }

    /**
     * Apply sorting to query
     */
    protected function applySorting(Builder $query, Request $request, array $config = [])
    {
        $sort = $request->get('sort');
        $defaultSort = $config['defaultSort'] ?? 'created_at:desc';

        if (!$sort) {
            $sort = $defaultSort;
        }

        $allowedSorts = $config['allowedSorts'] ?? [
            'id:asc' => 'ID ↑',
            'id:desc' => 'ID ↓',
            'nombre:asc' => 'Nombre A-Z',
            'nombre:desc' => 'Nombre Z-A',
            'precio:asc' => 'Precio ↑',
            'precio:desc' => 'Precio ↓',
            'created_at:asc' => 'Fecha ↑',
            'created_at:desc' => 'Fecha ↓',
        ];

        if (array_key_exists($sort, $allowedSorts)) {
            [$field, $direction] = explode(':', $sort);
            $query->orderBy($field, $direction);
        }
    }

    /**
     * Get filter configuration for the view
     */
    protected function getFilterConfig(): array
    {
        return [
            'searchFields' => [
                'nombre' => 'Nombre',
                'descripcion' => 'Descripción',
                'videojuego' => 'Videojuego',
                'categoria' => 'Categoría',
                'etiqueta' => 'Etiqueta'
            ],
            'filters' => [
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
                    'options' => $this->getVideojuegoOptions()
                ],
                [
                    'name' => 'precio',
                    'label' => 'Precio',
                    'type' => 'number_range'
                ],
                [
                    'name' => 'es_oferta',
                    'label' => 'En Oferta',
                    'type' => 'boolean'
                ],
                [
                    'name' => 'created_at',
                    'label' => 'Fecha de Creación',
                    'type' => 'date_range'
                ],
                [
                    'name' => 'fecha_publicacion',
                    'label' => 'Fecha de Publicación',
                    'type' => 'date_range'
                ]
            ],
            'sortOptions' => [
                'id:asc' => 'ID ↑',
                'id:desc' => 'ID ↓',
                'nombre:asc' => 'Nombre A-Z',
                'nombre:desc' => 'Nombre Z-A',
                'precio:asc' => 'Precio ↑',
                'precio:desc' => 'Precio ↓',
                'created_at:desc' => 'Más recientes',
                'created_at:asc' => 'Más antiguos',
                'fecha_publicacion:desc' => 'Publicación reciente',
                'fecha_publicacion:asc' => 'Publicación antigua'
            ]
        ];
    }

    /**
     * Get dynamic videojuego options from database
     */
    protected function getVideojuegoOptions(): array
    {
        $modelClass = $this->getModelClass();
        return $modelClass::whereNotNull('videojuego')
            ->distinct()
            ->pluck('videojuego')
            ->mapWithKeys(fn($item) => [$item => ucfirst($item)])
            ->toArray();
    }

    /**
     * Get the model class for the controller
     */
    abstract protected function getModelClass(): string;

    /**
     * Export filtered results
     */
    public function export(Request $request)
    {
        $modelClass = $this->getModelClass();
        $query = $modelClass::query();
        
        $config = $this->getQueryConfig();
        $this->applyFilters($query, $request, $config);
        
        $data = $query->get();
        
        $filename = strtolower(class_basename($modelClass)) . '_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Headers
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()->toArray()));
                
                // Data rows
                foreach ($data as $row) {
                    fputcsv($file, $row->toArray());
                }
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get query configuration for filtering
     */
    protected function getQueryConfig(): array
    {
        return [
            'searchFields' => ['nombre', 'descripcion', 'videojuego', 'categoria'],
            'fieldSearches' => ['nombre', 'descripcion', 'videojuego', 'categoria', 'etiqueta'],
            'exactFilters' => ['rareza', 'videojuego'],
            'booleanFilters' => ['es_oferta'],
            'rangeFilters' => ['precio'],
            'dateRangeFilters' => ['created_at', 'fecha_publicacion'],
            'allowedSorts' => [
                'id:asc' => 'ID ↑',
                'id:desc' => 'ID ↓',
                'nombre:asc' => 'Nombre A-Z',
                'nombre:desc' => 'Nombre Z-A',
                'precio:asc' => 'Precio ↑',
                'precio:desc' => 'Precio ↓',
                'created_at:desc' => 'Más recientes',
                'created_at:asc' => 'Más antiguos',
                'fecha_publicacion:desc' => 'Publicación reciente',
                'fecha_publicacion:asc' => 'Publicación antigua'
            ],
            'defaultSort' => 'created_at:desc',
            'customFilters' => [
                'price_range' => function($query, $value) {
                    if ($value === 'low') {
                        $query->where('precio', '<', 50);
                    } elseif ($value === 'medium') {
                        $query->whereBetween('precio', [50, 200]);
                    } elseif ($value === 'high') {
                        $query->where('precio', '>', 200);
                    }
                }
            ]
        ];
    }
}