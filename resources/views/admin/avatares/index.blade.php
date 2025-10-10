@extends('layouts.admin')

@section('title', 'Avatares - TylingoShop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-emoji-smile"></i> Avatares</h1>
    <a href="{{ route('admin.avatares.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Avatar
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
                    @forelse($avatares as $avatar)
                        <tr>
                            <td>{{ $avatar->id }}</td>
                            <td>
                                @if($avatar->imagen_path)
                                    <img src="{{ $avatar->imagen_url }}" alt="{{ $avatar->nombre }}" 
                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded" style="width: 60px; height: 60px;"></div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $avatar->nombre }}</strong>
                                @if($avatar->etiqueta)
                                    <br><small class="text-muted">{{ $avatar->etiqueta }}</small>
                                @endif
                            </td>
                            <td>{{ $avatar->videojuego ?? '-' }}</td>
                            <td>
                                @if($avatar->rareza)
                                    <span class="badge badge-rareza badge-{{ $avatar->rareza }}">
                                        {{ ucfirst($avatar->rareza) }}
                                    </span>
                                @endif
                            </td>
                            <td>${{ number_format($avatar->precio, 2) }}</td>
                            <td>
                                @if($avatar->es_oferta)
                                    <span class="badge bg-danger">
                                        ${{ number_format($avatar->precio_oferta, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.avatares.edit', $avatar) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.avatares.destroy', $avatar) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este avatar?')">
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
                                <p class="text-muted mb-0">No hay avatares registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $avatares->links() }}
</div>
@endsection
