@extends('layouts.admin')

@section('title', 'Editar Personaje - TylingoShop')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.personajes.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-pencil"></i> Editar Personaje</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.personajes.update', $personaje) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" name="nombre" value="{{ old('nombre', $personaje->nombre) }}" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $personaje->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="videojuego" class="form-label">Videojuego</label>
                            <input type="text" class="form-control @error('videojuego') is-invalid @enderror" 
                                   id="videojuego" name="videojuego" value="{{ old('videojuego', $personaje->videojuego) }}">
                            @error('videojuego')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <input type="text" class="form-control @error('categoria') is-invalid @enderror" 
                                   id="categoria" name="categoria" value="{{ old('categoria', $personaje->categoria) }}">
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rareza" class="form-label">Rareza</label>
                            <select class="form-select @error('rareza') is-invalid @enderror" 
                                    id="rareza" name="rareza">
                                <option value="">Seleccionar...</option>
                                <option value="comun" {{ old('rareza', $personaje->rareza) == 'comun' ? 'selected' : '' }}>Común</option>
                                <option value="raro" {{ old('rareza', $personaje->rareza) == 'raro' ? 'selected' : '' }}>Raro</option>
                                <option value="epico" {{ old('rareza', $personaje->rareza) == 'epico' ? 'selected' : '' }}>Épico</option>
                                <option value="legendario" {{ old('rareza', $personaje->rareza) == 'legendario' ? 'selected' : '' }}>Legendario</option>
                            </select>
                            @error('rareza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="etiqueta" class="form-label">Etiqueta</label>
                            <input type="text" class="form-control @error('etiqueta') is-invalid @enderror" 
                                   id="etiqueta" name="etiqueta" value="{{ old('etiqueta', $personaje->etiqueta) }}">
                            @error('etiqueta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" min="0" 
                                       class="form-control @error('precio') is-invalid @enderror" 
                                       id="precio" name="precio" value="{{ old('precio', $personaje->precio) }}" required>
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mb-3" id="precio_oferta_container" style="display: {{ old('es_oferta', $personaje->es_oferta) ? 'block' : 'none' }};">
                            <label for="precio_oferta" class="form-label">Precio Oferta</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" min="0" 
                                       class="form-control @error('precio_oferta') is-invalid @enderror" 
                                       id="precio_oferta" name="precio_oferta" value="{{ old('precio_oferta', $personaje->precio_oferta) }}">
                                @error('precio_oferta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="es_oferta" 
                                   name="es_oferta" value="1" {{ old('es_oferta', $personaje->es_oferta) ? 'checked' : '' }}
                                   onchange="togglePrecioOferta()">
                            <label class="form-check-label" for="es_oferta">
                                Marcar como oferta
                            </label>
                        </div>
                    </div>

                    @if($personaje->imagen_path)
                        <div class="mb-3">
                            <label class="form-label">Imagen Actual</label>
                            <div>
                                <img src="{{ $personaje->imagen_url }}" alt="{{ $personaje->nombre }}" 
                                     class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="imagen" class="form-label">{{ $personaje->imagen_path ? 'Cambiar Imagen' : 'Imagen' }}</label>
                        <input type="file" class="form-control @error('imagen') is-invalid @enderror" 
                               id="imagen" name="imagen" accept="image/*">
                        @error('imagen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Personaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePrecioOferta() {
    const checkbox = document.getElementById('es_oferta');
    const container = document.getElementById('precio_oferta_container');
    const input = document.getElementById('precio_oferta');
    
    if (checkbox.checked) {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
        input.value = '';
    }
}
</script>
@endsection
