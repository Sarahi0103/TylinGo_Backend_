@extends('layouts.admin')

@section('title', 'Dashboard - TylingoShop')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold unsc-title mb-2">DASHBOARD</h1>
    <p class="text-blue-300 uppercase tracking-wider text-sm">Centro de control administrativo</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card Personajes -->
    <div class="glass-card p-6 unsc-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 glass-card flex items-center justify-center">
                <i data-feather="user" class="text-unsc w-6 h-6"></i>
            </div>
            <span class="text-xs bg-blue-600 px-3 py-1 rounded-full uppercase font-bold">Personajes</span>
        </div>
        <div class="text-4xl font-bold text-unsc mb-2">{{ \App\Models\Personaje::count() }}</div>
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
        <div class="text-4xl font-bold text-green-400 mb-2">{{ \App\Models\Moneda::count() }}</div>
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
        <div class="text-4xl font-bold text-purple-400 mb-2">{{ \App\Models\Skin::count() }}</div>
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
        <div class="text-4xl font-bold text-yellow-400 mb-2">{{ \App\Models\Avatar::count() }}</div>
        <p class="text-blue-300 text-sm uppercase tracking-wide">Total registrados</p>
    </div>
</div>

<!-- Productos Recientes -->
<div class="glass-card p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold unsc-title">PRODUCTOS RECIENTES</h2>
        <i data-feather="package" class="text-unsc w-6 h-6"></i>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-unsc/30">
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Imagen</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Nombre</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Tipo</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Rareza</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Precio</th>
                    <th class="text-left py-3 px-4 text-blue-300 uppercase text-xs tracking-wider">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productosRecientes as $producto)
                    <tr class="border-b border-unsc/10 hover:bg-unsc/10 transition">
                        <td class="py-3 px-4">
                            @if($producto->imagen_path)
                                <img src="{{ asset($producto->imagen_path) }}" alt="{{ $producto->nombre }}" 
                                     class="w-12 h-12 object-cover rounded-lg border border-unsc/30">
                            @else
                                <div class="w-12 h-12 bg-gray-800 rounded-lg border border-unsc/30"></div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-blue-100 font-semibold">{{ $producto->nombre }}</td>
                        <td class="py-3 px-4">
                            <span class="text-xs bg-gray-700 px-3 py-1 rounded-full uppercase">{{ $producto->tipo }}</span>
                        </td>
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
                        <td colspan="6" class="py-8 text-center text-blue-400">
                            <i data-feather="inbox" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                            <p class="uppercase tracking-wider">No hay productos registrados</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
