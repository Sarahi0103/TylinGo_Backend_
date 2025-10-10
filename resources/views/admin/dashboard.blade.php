@extends('layouts.admin')

@section('title', 'Dashboard - TylingoShop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Personajes</h5>
                <p class="card-text display-6">{{ \App\Models\Personaje::count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Monedas</h5>
                <p class="card-text display-6">{{ \App\Models\Moneda::count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Skins</h5>
                <p class="card-text display-6">{{ \App\Models\Skin::count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Avatares</h5>
                <p class="card-text display-6">{{ \App\Models\Avatar::count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Productos Recientes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Rareza</th>
                                <th>Precio</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productosRecientes as $producto)
                                <tr>
                                    <td>
                                        @if($producto->imagen_path)
                                            <img src="{{ asset($producto->imagen_path) }}" alt="{{ $producto->nombre }}" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div style="width: 50px; height: 50px; background: #ddd;"></div>
                                        @endif
                                    </td>
                                    <td>{{ $producto->nombre }}</td>
                                    <td><span class="badge bg-secondary">{{ $producto->tipo }}</span></td>
                                    <td>
                                        @if($producto->rareza)
                                            <span class="badge badge-rareza badge-{{ $producto->rareza }}">
                                                {{ ucfirst($producto->rareza) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>${{ number_format($producto->precio, 2) }}</td>
                                    <td>{{ date('d/m/Y', strtotime($producto->created_at)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay productos registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
