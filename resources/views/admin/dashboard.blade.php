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

<!-- Advanced Filters for Recent Products -->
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
@endsection
