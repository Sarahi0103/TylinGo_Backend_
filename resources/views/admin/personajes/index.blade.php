@extends('layouts.admin')

@section('title', 'Personajes - TylingoShop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-person"></i> Personajes</h1>
    <a href="{{ route('admin.personajes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Personaje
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
                    @forelse($personajes as $personaje)
                        <tr>
                            <td>{{ $personaje->id }}</td>
                            <td>
                                @if($personaje->imagen_path)
                                    <img src="{{ $personaje->imagen_url }}" alt="{{ $personaje->nombre }}" 
                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded" style="width: 60px; height: 60px;"></div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $personaje->nombre }}</strong>
                                @if($personaje->etiqueta)
                                    <br><small class="text-muted">{{ $personaje->etiqueta }}</small>
                                @endif
                            </td>
                            <td>{{ $personaje->videojuego ?? '-' }}</td>
                            <td>
                                @if($personaje->rareza)
                                    <span class="badge badge-rareza badge-{{ $personaje->rareza }}">
                                        {{ ucfirst($personaje->rareza) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                ${{ number_format($personaje->precio, 2) }}
                            </td>
                            <td>
                                @if($personaje->es_oferta)
                                    <span class="badge bg-danger">
                                        ${{ number_format($personaje->precio_oferta, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.personajes.edit', $personaje) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.personajes.destroy', $personaje) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este personaje?')">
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
                                <p class="text-muted mb-0">No hay personajes registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $personajes->links() }}
</div>
@endsection
