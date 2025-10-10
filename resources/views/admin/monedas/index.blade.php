@extends('layouts.admin')

@section('title', 'Monedas - TylingoShop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-coin"></i> Monedas</h1>
    <a href="{{ route('admin.monedas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Moneda
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Videojuego</th>
                        <th>Rareza</th>
                        <th>Precio</th>
                        <th>Oferta</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monedas as $moneda)
                        <tr>
                            <td>{{ $moneda->id }}</td>
                            <td>
                                @if($moneda->imagen_path)
                                    <img src="{{ $moneda->imagen_url }}" alt="{{ $moneda->nombre }}" 
                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded" style="width: 60px; height: 60px;"></div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $moneda->nombre }}</strong>
                                @if($moneda->etiqueta)
                                    <br><small class="text-muted">{{ $moneda->etiqueta }}</small>
                                @endif
                            </td>
                            <td>{{ $moneda->videojuego ?? '-' }}</td>
                            <td>
                                @if($moneda->rareza)
                                    <span class="badge badge-rareza badge-{{ $moneda->rareza }}">
                                        {{ ucfirst($moneda->rareza) }}
                                    </span>
                                @endif
                            </td>
                            <td>${{ number_format($moneda->precio, 2) }}</td>
                            <td>
                                @if($moneda->es_oferta)
                                    <span class="badge bg-danger">
                                        ${{ number_format($moneda->precio_oferta, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.monedas.edit', $moneda) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.monedas.destroy', $moneda) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta moneda?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="text-muted mb-0">No hay monedas registradas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $monedas->links() }}
</div>
@endsection
