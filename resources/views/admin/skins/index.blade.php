@extends('layouts.admin')

@section('title', 'Skins - TylingoShop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-palette"></i> Skins</h1>
    <a href="{{ route('admin.skins.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Skin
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
                    @forelse($skins as $skin)
                        <tr>
                            <td>{{ $skin->id }}</td>
                            <td>
                                @if($skin->imagen_path)
                                    <img src="{{ $skin->imagen_url }}" alt="{{ $skin->nombre }}" 
                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded" style="width: 60px; height: 60px;"></div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $skin->nombre }}</strong>
                                @if($skin->etiqueta)
                                    <br><small class="text-muted">{{ $skin->etiqueta }}</small>
                                @endif
                            </td>
                            <td>{{ $skin->videojuego ?? '-' }}</td>
                            <td>
                                @if($skin->rareza)
                                    <span class="badge badge-rareza badge-{{ $skin->rareza }}">
                                        {{ ucfirst($skin->rareza) }}
                                    </span>
                                @endif
                            </td>
                            <td>${{ number_format($skin->precio, 2) }}</td>
                            <td>
                                @if($skin->es_oferta)
                                    <span class="badge bg-danger">
                                        ${{ number_format($skin->precio_oferta, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.skins.edit', $skin) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.skins.destroy', $skin) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este skin?')">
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
                                <p class="text-muted mb-0">No hay skins registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $skins->links() }}
</div>
@endsection
