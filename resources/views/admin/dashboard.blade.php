@extends('layouts.admin')

@section('title', 'Dashboard - TylingoShop')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold unsc-title mb-2">DASHBOARD</h1>
    <p class="text-blue-300 uppercase tracking-wider text-sm">Centro de control administrativo</p>
</div>

<!-- Enhanced Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card Personajes -->
    <div class="glass-card p-6 unsc-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 glass-card flex items-center justify-center">
                <i data-feather="user" class="text-unsc w-6 h-6"></i>
            </div>
            <span class="text-xs bg-blue-600 px-3 py-1 rounded-full uppercase font-bold">Personajes</span>
        </div>
        <div class="text-4xl font-bold text-unsc mb-2">{{ number_format($stats['personajes']) }}</div>
        <p class="text-blue-300 text-sm uppercase tracking-wide">Total registrados</p>
    </div>

    <!-- Card Monedas -->
    <div class="glass-card p-6 unsc-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 glass-card flex items-center justify-center">
                <i data-feather="dollar-sign" class="text-green-400 w-6 h-6"></i>
            </div>
            <span class="text-xs bg-green-600 px-3 py-1 rounded-full uppercase font-bold">Monedas</span>
        </div>
        <div class="text-4xl font-bold text-green-400 mb-2">{{ number_format($stats['monedas']) }}</div>
        <p class="text-blue-300 text-sm uppercase tracking-wide">Total registradas</p>
    </div>

    <!-- Card Skins -->
    <div class="glass-card p-6 unsc-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 glass-card flex items-center justify-center">
                <i data-feather="star" class="text-purple-400 w-6 h-6"></i>
            </div>
            <span class="text-xs bg-purple-600 px-3 py-1 rounded-full uppercase font-bold">Skins</span>
        </div>
        <div class="text-4xl font-bold text-purple-400 mb-2">{{ number_format($stats['skins']) }}</div>
        <p class="text-blue-300 text-sm uppercase tracking-wide">Total registrados</p>
    </div>

    <!-- Card Avatares -->
    <div class="glass-card p-6 unsc-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 glass-card flex items-center justify-center">
                <i data-feather="smile" class="text-yellow-400 w-6 h-6"></i>
            </div>
            <span class="text-xs bg-yellow-600 px-3 py-1 rounded-full uppercase font-bold">Avatares</span>
        </div>
        <div class="text-4xl font-bold text-yellow-400 mb-2">{{ number_format($stats['avatares']) }}</div>
        <p class="text-blue-300 text-sm uppercase tracking-wide">Total registrados</p>
    </div>
</div>

<!-- Advanced Analytics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Products -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="package" class="text-cyan-400 w-8 h-8"></i>
            <span class="text-xs bg-cyan-600 px-2 py-1 rounded-full">TOTAL</span>
        </div>
        <div class="text-3xl font-bold text-cyan-400 mb-1">{{ number_format($stats['total_productos']) }}</div>
        <p class="text-blue-300 text-xs uppercase">Productos totales</p>
    </div>

    <!-- Active Offers -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="tag" class="text-red-400 w-8 h-8"></i>
            <span class="text-xs bg-red-600 px-2 py-1 rounded-full">OFERTAS</span>
        </div>
        <div class="text-3xl font-bold text-red-400 mb-1">{{ number_format($stats['ofertas_activas']) }}</div>
        <p class="text-blue-300 text-xs uppercase">En oferta</p>
    </div>

    <!-- Inventory Value -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="trending-up" class="text-emerald-400 w-8 h-8"></i>
            <span class="text-xs bg-emerald-600 px-2 py-1 rounded-full">VALOR</span>
        </div>
        <div class="text-2xl font-bold text-emerald-400 mb-1">${{ number_format($stats['valor_total_inventario'], 0) }}</div>
        <p class="text-blue-300 text-xs uppercase">Valor inventario</p>
    </div>

    <!-- This Week -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="calendar" class="text-orange-400 w-8 h-8"></i>
            <span class="text-xs bg-orange-600 px-2 py-1 rounded-full">SEMANA</span>
        </div>
        <div class="text-3xl font-bold text-orange-400 mb-1">{{ number_format($stats['productos_esta_semana']) }}</div>
        <p class="text-blue-300 text-xs uppercase">Esta semana</p>
    </div>
</div>

<!-- Analytics Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Products by Rarity -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="pie-chart" class="w-5 h-5 mr-2"></i>
            Distribución por Rareza
        </h3>
        <div class="space-y-3">
            @foreach($analytics['por_rareza'] as $rareza => $data)
                @php
                    $percentage = $stats['total_productos'] > 0 ? ($data->total / $stats['total_productos']) * 100 : 0;
                    $rarezaClass = [
                        'comun' => 'bg-gray-600',
                        'raro' => 'bg-blue-600', 
                        'epico' => 'bg-purple-600',
                        'legendario' => 'bg-orange-600',
                        'mitico' => 'bg-yellow-600'
                    ][$rareza] ?? 'bg-gray-600';
                @endphp
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-4 h-4 rounded {{ $rarezaClass }}"></div>
                        <span class="text-blue-200 font-medium">{{ ucfirst($rareza ?? 'Sin definir') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ $data->total }}</span>
                        <span class="text-blue-400 text-sm">({{ number_format($percentage, 1) }}%)</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Top Games -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="gamepad-2" class="w-5 h-5 mr-2"></i>
            Top Videojuegos
        </h3>
        <div class="space-y-3">
            @foreach($analytics['por_videojuego']->take(6) as $game)
                @php
                    $percentage = $stats['total_productos'] > 0 ? ($game->total / $stats['total_productos']) * 100 : 0;
                @endphp
                <div class="flex items-center justify-between">
                    <span class="text-blue-200 font-medium">{{ $game->videojuego ?? 'Sin definir' }}</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ $game->total }}</span>
                        <span class="text-blue-400 text-sm">({{ number_format($percentage, 1) }}%)</span>
                    </div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-unsc h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Advanced Data Analysis Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Price Analysis -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="dollar-sign" class="w-5 h-5 mr-2"></i>
            Análisis de Precios
        </h3>
        <div class="space-y-4">
            @foreach($analytics['precios_promedio'] as $tipo => $precios)
                <div class="border-b border-unsc/20 pb-3">
                    <h4 class="text-blue-300 font-semibold mb-2">{{ ucfirst($tipo) }}</h4>
                    <div class="grid grid-cols-3 gap-2 text-sm">
                        <div class="text-center">
                            <div class="text-green-400 font-bold">${{ number_format($precios->promedio, 0) }}</div>
                            <div class="text-blue-400 text-xs">Promedio</div>
                        </div>
                        <div class="text-center">
                            <div class="text-blue-300 font-bold">${{ number_format($precios->minimo, 0) }}</div>
                            <div class="text-blue-400 text-xs">Mínimo</div>
                        </div>
                        <div class="text-center">
                            <div class="text-orange-400 font-bold">${{ number_format($precios->maximo, 0) }}</div>
                            <div class="text-blue-400 text-xs">Máximo</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Product Types Distribution -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="layers" class="w-5 h-5 mr-2"></i>
            Tipos de Productos
        </h3>
        <div class="space-y-3">
            @foreach($analytics['por_tipo'] as $tipo => $data)
                @php
                    $percentage = $stats['total_productos'] > 0 ? ($data->total / $stats['total_productos']) * 100 : 0;
                    $typeColors = [
                        'personaje' => 'text-cyan-400',
                        'skin' => 'text-purple-400', 
                        'moneda' => 'text-yellow-400',
                        'avatar' => 'text-green-400'
                    ];
                    $colorClass = $typeColors[$tipo] ?? 'text-blue-400';
                @endphp
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <i data-feather="package" class="w-4 h-4 {{ $colorClass }}"></i>
                        <span class="text-blue-200 font-medium">{{ ucfirst($tipo) }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ $data->total }}</span>
                        <span class="text-blue-400 text-sm">({{ number_format($percentage, 1) }}%)</span>
                    </div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-1.5">
                    <div class="bg-gradient-to-r from-unsc to-cyan-400 h-1.5 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Top Expensive Products -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="trending-up" class="w-5 h-5 mr-2"></i>
            Top Productos Caros
        </h3>
        <div class="space-y-3">
            @foreach($analytics['mas_caros'] as $index => $producto)
                <div class="flex items-center justify-between p-3 bg-unsc/10 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                        </div>
                        <div>
                            <div class="text-blue-100 font-medium text-sm">{{ Str::limit($producto->nombre, 20) }}</div>
                            <div class="text-blue-400 text-xs">{{ $producto->videojuego ?? 'Sin especificar' }}</div>
                        </div>
                    </div>
                    <div class="text-emerald-400 font-bold">${{ number_format($producto->precio, 0) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Products Timeline Analysis -->
<div class="glass-card p-6 mb-8">
    <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
        <i data-feather="activity" class="w-5 h-5 mr-2"></i>
        Actividad de Productos (Últimos {{ request('analytics_period', 30) }} días)
    </h3>
    
    @if($analytics['productos_por_dia']->isNotEmpty())
        <div class="grid grid-cols-7 gap-2 mb-4">
            @foreach($analytics['productos_por_dia']->take(14) as $dia)
                <div class="text-center">
                    <div class="text-xs text-blue-400 mb-1">{{ date('d/m', strtotime($dia->fecha)) }}</div>
                    <div class="h-20 bg-gray-700 rounded flex items-end">
                        @php
                            $maxCount = $analytics['productos_por_dia']->max('total');
                            $height = $maxCount > 0 ? ($dia->total / $maxCount) * 100 : 0;
                        @endphp
                        <div class="w-full bg-gradient-to-t from-unsc to-cyan-400 rounded-b" style="height: {{ $height }}%"></div>
                    </div>
                    <div class="text-xs text-white font-bold mt-1">{{ $dia->total }}</div>
                </div>
            @endforeach
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="text-center p-3 bg-unsc/10 rounded-lg">
                <div class="text-2xl font-bold text-green-400">{{ $analytics['productos_por_dia']->sum('total') }}</div>
                <div class="text-blue-300 uppercase text-xs">Total Período</div>
            </div>
            <div class="text-center p-3 bg-unsc/10 rounded-lg">
                <div class="text-2xl font-bold text-blue-400">{{ number_format($analytics['productos_por_dia']->avg('total'), 1) }}</div>
                <div class="text-blue-300 uppercase text-xs">Promedio/Día</div>
            </div>
            <div class="text-center p-3 bg-unsc/10 rounded-lg">
                <div class="text-2xl font-bold text-orange-400">{{ $analytics['productos_por_dia']->max('total') }}</div>
                <div class="text-blue-300 uppercase text-xs">Pico Máximo</div>
            </div>
        </div>
    @else
        <div class="text-center py-8 text-blue-400">
            <i data-feather="calendar" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
            <p class="uppercase tracking-wider">No hay datos suficientes para mostrar la actividad</p>
        </div>
    @endif
</div>

<!-- Key Performance Indicators -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Offer Conversion Rate -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="percent" class="text-red-400 w-8 h-8"></i>
            <span class="text-xs bg-red-600 px-2 py-1 rounded-full">CONVERSIÓN</span>
        </div>
        @php
            $offerRate = $stats['total_productos'] > 0 ? ($stats['ofertas_activas'] / $stats['total_productos']) * 100 : 0;
        @endphp
        <div class="text-3xl font-bold text-red-400 mb-1">{{ number_format($offerRate, 1) }}%</div>
        <p class="text-blue-300 text-xs uppercase">Productos en oferta</p>
    </div>

    <!-- Average Product Value -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="target" class="text-purple-400 w-8 h-8"></i>
            <span class="text-xs bg-purple-600 px-2 py-1 rounded-full">PROMEDIO</span>
        </div>
        @php
            $avgValue = $stats['total_productos'] > 0 ? $stats['valor_total_inventario'] / $stats['total_productos'] : 0;
        @endphp
        <div class="text-2xl font-bold text-purple-400 mb-1">${{ number_format($avgValue, 0) }}</div>
        <p class="text-blue-300 text-xs uppercase">Valor promedio</p>
    </div>

    <!-- Weekly Growth -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="trending-up" class="text-green-400 w-8 h-8"></i>
            <span class="text-xs bg-green-600 px-2 py-1 rounded-full">CRECIMIENTO</span>
        </div>
        @php
            $weeklyGrowth = $stats['total_productos'] > 0 ? ($stats['productos_esta_semana'] / $stats['total_productos']) * 100 : 0;
        @endphp
        <div class="text-3xl font-bold text-green-400 mb-1">{{ number_format($weeklyGrowth, 1) }}%</div>
        <p class="text-blue-300 text-xs uppercase">Crecimiento semanal</p>
    </div>

    <!-- Catalog Diversity -->
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-2">
            <i data-feather="shuffle" class="text-indigo-400 w-8 h-8"></i>
            <span class="text-xs bg-indigo-600 px-2 py-1 rounded-full">DIVERSIDAD</span>
        </div>
        @php
            $uniqueGames = $analytics['por_videojuego']->count();
        @endphp
        <div class="text-3xl font-bold text-indigo-400 mb-1">{{ $uniqueGames }}</div>
        <p class="text-blue-300 text-xs uppercase">Videojuegos únicos</p>
    </div>
</div>

<!-- Additional Analytics Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Data Quality Analysis -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="check-circle" class="w-5 h-5 mr-2"></i>
            Calidad de Datos
        </h3>
        <div class="space-y-4">
            @php
                $total = $stats['total_productos'];
                $quality = $analytics['calidad_datos'];
            @endphp
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-blue-200">Con Imagen</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($quality['con_imagen']) }}</span>
                        <span class="text-green-400 text-sm">({{ $total > 0 ? number_format(($quality['con_imagen'] / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-blue-200">Con Descripción</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($quality['con_descripcion']) }}</span>
                        <span class="text-green-400 text-sm">({{ $total > 0 ? number_format(($quality['con_descripcion'] / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-blue-200">Con Videojuego</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($quality['con_videojuego']) }}</span>
                        <span class="text-green-400 text-sm">({{ $total > 0 ? number_format(($quality['con_videojuego'] / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-blue-200">Con Rareza</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($quality['con_rareza']) }}</span>
                        <span class="text-green-400 text-sm">({{ $total > 0 ? number_format(($quality['con_rareza'] / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-unsc/20">
                    <div class="flex items-center justify-between">
                        <span class="text-blue-200 font-semibold">Datos Completos</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-cyan-400 font-bold text-lg">{{ number_format($quality['completos']) }}</span>
                            <span class="text-cyan-400 text-sm">({{ $total > 0 ? number_format(($quality['completos'] / $total) * 100, 1) : 0 }}%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Price Range Distribution -->
    <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
            <i data-feather="bar-chart-3" class="w-5 h-5 mr-2"></i>
            Distribución de Precios
        </h3>
        <div class="space-y-4">
            @php
                $ranges = $analytics['rangos_precios'];
                $totalRanges = $ranges['economicos'] + $ranges['medios'] + $ranges['premium'];
            @endphp
            
            <div class="space-y-3">
                <!-- Económicos -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-green-500 rounded"></div>
                        <span class="text-blue-200">Económicos (&lt;$50)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($ranges['economicos']) }}</span>
                        <span class="text-green-400 text-sm">({{ $totalRanges > 0 ? number_format(($ranges['economicos'] / $totalRanges) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalRanges > 0 ? ($ranges['economicos'] / $totalRanges) * 100 : 0 }}%"></div>
                </div>

                <!-- Medios -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-yellow-500 rounded"></div>
                        <span class="text-blue-200">Medios ($50-$200)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($ranges['medios']) }}</span>
                        <span class="text-yellow-400 text-sm">({{ $totalRanges > 0 ? number_format(($ranges['medios'] / $totalRanges) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $totalRanges > 0 ? ($ranges['medios'] / $totalRanges) * 100 : 0 }}%"></div>
                </div>

                <!-- Premium -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-red-500 rounded"></div>
                        <span class="text-blue-200">Premium (&gt;$200)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-white font-bold">{{ number_format($ranges['premium']) }}</span>
                        <span class="text-red-400 text-sm">({{ $totalRanges > 0 ? number_format(($ranges['premium'] / $totalRanges) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalRanges > 0 ? ($ranges['premium'] / $totalRanges) * 100 : 0 }}%"></div>
                </div>
            </div>

            <!-- Summary stats -->
            <div class="pt-4 border-t border-unsc/20">
                <div class="grid grid-cols-3 gap-2 text-center text-sm">
                    <div>
                        <div class="text-green-400 font-bold">${{ number_format($analytics['precios_promedio']->min('minimo') ?? 0, 0) }}</div>
                        <div class="text-blue-400 text-xs">Mín. Global</div>
                    </div>
                    <div>
                        <div class="text-blue-400 font-bold">${{ number_format($analytics['precios_promedio']->avg('promedio') ?? 0, 0) }}</div>
                        <div class="text-blue-400 text-xs">Promedio</div>
                    </div>
                    <div>
                        <div class="text-red-400 font-bold">${{ number_format($analytics['precios_promedio']->max('maximo') ?? 0, 0) }}</div>
                        <div class="text-blue-400 text-xs">Máx. Global</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity by Game -->
<div class="glass-card p-6 mb-8">
    <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
        <i data-feather="clock" class="w-5 h-5 mr-2"></i>
        Actividad Reciente por Videojuego
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach($analytics['recientes_por_juego'] as $juego)
            <div class="bg-unsc/10 p-4 rounded-lg">
                <div class="text-blue-100 font-semibold text-sm mb-2">{{ $juego->videojuego }}</div>
                <div class="text-2xl font-bold text-cyan-400 mb-1">{{ $juego->total }}</div>
                <div class="text-blue-400 text-xs">Última: {{ date('d/m/Y', strtotime($juego->ultima_fecha)) }}</div>
            </div>
        @endforeach
    </div>
</div>

<!-- Offers Analysis -->
@if($analytics['analisis_ofertas']['total_ofertas'] > 0)
<div class="glass-card p-6 mb-8">
    <h3 class="text-xl font-bold text-blue-200 mb-4 flex items-center">
        <i data-feather="tag" class="w-5 h-5 mr-2"></i>
        Análisis de Ofertas
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-4 bg-red-600/20 rounded-lg">
            <div class="text-3xl font-bold text-red-400 mb-2">{{ number_format($analytics['analisis_ofertas']['total_ofertas']) }}</div>
            <div class="text-blue-300 text-sm uppercase">Productos en Oferta</div>
        </div>
        <div class="text-center p-4 bg-green-600/20 rounded-lg">
            <div class="text-2xl font-bold text-green-400 mb-2">${{ number_format($analytics['analisis_ofertas']['valor_ofertas'], 0) }}</div>
            <div class="text-blue-300 text-sm uppercase">Valor Total Ofertas</div>
        </div>
        <div class="text-center p-4 bg-yellow-600/20 rounded-lg">
            <div class="text-3xl font-bold text-yellow-400 mb-2">{{ number_format($analytics['analisis_ofertas']['descuento_promedio'], 1) }}%</div>
            <div class="text-blue-300 text-sm uppercase">Descuento Promedio</div>
        </div>
    </div>
</div>
@endif

<!-- Advanced Filters for Recent Products -->
<div id="productos-section">
<x-admin-filters 
    :route="route('admin.dashboard')"
    :filters="$filters ?? []"
    :sort-options="$sortOptions ?? []"
    :search-fields="$searchFields ?? []"
    :current-filters="$currentFilters ?? []"
    :total-results="$totalResults ?? 0"
    result-text="productos recientes"
/>

<!-- Productos Recientes con filtros -->
<div class="glass-card p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold unsc-title">PRODUCTOS RECIENTES</h2>
        <i data-feather="package" class="text-unsc w-6 h-6"></i>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-unsc/30">
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">ID</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Imagen</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Nombre</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Tipo</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Videojuego</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Rareza</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Precio</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProducts as $producto)
                    <tr class="border-b border-unsc/10 hover:bg-unsc/10 transition">
                        <td class="py-3 px-4 text-blue-100 font-mono text-sm">{{ $producto->id }}</td>
                        <td class="py-3 px-4">
                            @if($producto->imagen_path)
                                <img src="{{ asset($producto->imagen_path) }}" alt="{{ $producto->nombre }}" 
                                     class="w-12 h-12 object-cover rounded-lg border border-unsc/30">
                            @else
                                <div class="w-12 h-12 bg-gray-800 rounded-lg border border-unsc/30 flex items-center justify-center">
                                    <i data-feather="image" class="w-6 h-6 text-gray-600"></i>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-blue-100 font-semibold">{{ $producto->nombre }}</td>
                        <td class="py-3 px-4">
                            <span class="text-xs bg-gray-700 px-3 py-1 rounded-full uppercase">{{ $producto->tipo }}</span>
                        </td>
                        <td class="py-3 px-4 text-blue-300">{{ $producto->videojuego ?? '-' }}</td>
                        <td class="py-3 px-4">
                            @if($producto->rareza)
                                <span class="text-xs px-3 py-1 rounded-full uppercase font-bold badge-{{ $producto->rareza }}">
                                    {{ ucfirst($producto->rareza) }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-unsc font-bold">${{ number_format($producto->precio, 2) }}</td>
                        <td class="py-3 px-4 text-blue-300 text-sm">{{ date('d/m/Y', strtotime($producto->created_at)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-blue-400">
                            <i data-feather="inbox" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                            <p class="uppercase tracking-wider">No hay productos que coincidan con los filtros</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($recentProducts->hasPages())
        <div class="mt-6">
            {{ $recentProducts->links() }}
        </div>
    @endif
</div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Si hay filtros aplicados, desplazarse automáticamente a la sección de productos
    const currentFilters = @json($currentFilters ?? []);
    const hasFilters = Object.keys(currentFilters).some(key => 
        currentFilters[key] && !['page', 'analytics_period'].includes(key)
    );
    
    if (hasFilters) {
        setTimeout(() => {
            const productosSection = document.getElementById('productos-section');
            if (productosSection) {
                productosSection.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        }, 500); // Esperar un poco para que cargue todo
    }
});
</script>
@endpush

@endsection
