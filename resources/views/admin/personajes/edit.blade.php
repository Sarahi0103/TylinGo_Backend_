@extends('layouts.admin')

@section('title', 'Editar Personaje - TylingoShop')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-4xl font-bold tech-title mb-2">EDITAR PERSONAJE</h1>
        <p class="text-blue-300 uppercase tracking-wider text-sm">Modificar datos del personaje</p>
    </div>
    <a href="{{ route('admin.personajes.index') }}" class="btn-primary-theme px-6 py-3 rounded-lg flex items-center space-x-2">
        <i data-feather="arrow-left" class="w-5 h-5"></i>
        <span>VOLVER</span>
    </a>
</div>

<div class="glass-card max-w-4xl">
    <form action="{{ route('admin.personajes.update', $personaje) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                Nombre *
            </label>
            <input type="text" 
                   class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('nombre') border-red-500 @enderror" 
                   id="nombre" name="nombre" value="{{ old('nombre', $personaje->nombre) }}" 
                   placeholder="Ej: Master Chief" required>
            @error('nombre')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Descripción -->
        <div>
            <label for="descripcion" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                Descripción
            </label>
            <textarea class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('descripcion') border-red-500 @enderror" 
                      id="descripcion" name="descripcion" rows="4" 
                      placeholder="Descripción detallada del personaje...">{{ old('descripcion', $personaje->descripcion) }}</textarea>
            @error('descripcion')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Videojuego y Categoría -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="videojuego" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Videojuego
                </label>
                <input type="text" 
                       class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('videojuego') border-red-500 @enderror" 
                       id="videojuego" name="videojuego" value="{{ old('videojuego', $personaje->videojuego) }}"
                       placeholder="Ej: Fortnite, Minecraft">
                @error('videojuego')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="categoria" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Categoría
                </label>
                <input type="text" 
                       class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('categoria') border-red-500 @enderror" 
                       id="categoria" name="categoria" value="{{ old('categoria', $personaje->categoria) }}"
                       placeholder="Ej: Star Wars, Marvel">
                @error('categoria')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Rareza y Etiqueta -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="rareza" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Rareza
                </label>
                <select class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('rareza') border-red-500 @enderror" 
                        id="rareza" name="rareza">
                    <option value="" class="bg-gray-900">Seleccionar...</option>
                    <option value="comun" class="bg-gray-900" {{ old('rareza', $personaje->rareza) == 'comun' ? 'selected' : '' }}>Común</option>
                    <option value="raro" class="bg-gray-900" {{ old('rareza', $personaje->rareza) == 'raro' ? 'selected' : '' }}>Raro</option>
                    <option value="epico" class="bg-gray-900" {{ old('rareza', $personaje->rareza) == 'epico' ? 'selected' : '' }}>Épico</option>
                    <option value="legendario" class="bg-gray-900" {{ old('rareza', $personaje->rareza) == 'legendario' ? 'selected' : '' }}>Legendario</option>
                </select>
                @error('rareza')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="etiqueta" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Etiqueta
                </label>
                <input type="text" 
                       class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('etiqueta') border-red-500 @enderror" 
                       id="etiqueta" name="etiqueta" value="{{ old('etiqueta', $personaje->etiqueta) }}"
                       placeholder="Ej: accion, festival, romantico">
                @error('etiqueta')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Precio y Precio Oferta -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="precio" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Precio *
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400 font-bold">$</span>
                    <input type="number" step="0.01" min="0" 
                           class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg pl-10 pr-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('precio') border-red-500 @enderror" 
                           id="precio" name="precio" value="{{ old('precio', $personaje->precio) }}" 
                           placeholder="0.00" required>
                </div>
                @error('precio')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="precio_oferta_container" style="display: {{ old('es_oferta', $personaje->es_oferta) ? 'block' : 'none' }};">
                <label for="precio_oferta" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                    Precio Oferta
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-cyan-400 font-bold">$</span>
                    <input type="number" step="0.01" min="0" 
                           class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg pl-10 pr-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('precio_oferta') border-red-500 @enderror" 
                           id="precio_oferta" name="precio_oferta" value="{{ old('precio_oferta', $personaje->precio_oferta) }}"
                           placeholder="0.00">
                </div>
                @error('precio_oferta')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Checkbox Oferta -->
        <div class="flex items-center space-x-3">
            <input type="checkbox" id="es_oferta" name="es_oferta" value="1" 
                   class="w-5 h-5 text-cyan-500 bg-gray-900 border-cyan-500/30 rounded focus:ring-cyan-400" 
                   {{ old('es_oferta', $personaje->es_oferta) ? 'checked' : '' }}
                   onchange="togglePrecioOferta()">
            <label for="es_oferta" class="text-blue-300 uppercase text-sm font-bold tracking-wider cursor-pointer">
                Marcar como oferta
            </label>
        </div>

        <!-- Imagen Actual -->
        @if($personaje->imagen_path)
            <div class="border-2 border-cyan-500/30 rounded-lg p-4">
                <label class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-3">
                    Imagen Actual
                </label>
                <img src="{{ $personaje->imagen_url }}" alt="{{ $personaje->nombre }}" 
                     class="rounded-lg border-2 border-cyan-400/50 max-w-xs">
            </div>
        @endif>

        <!-- Imagen Nueva -->
        <div>
            <label for="imagen" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                {{ $personaje->imagen_path ? 'Cambiar Imagen' : 'Imagen' }}
            </label>
            <input type="file" 
                   class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-600 file:text-white hover:file:bg-cyan-700 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('imagen') border-red-500 @enderror" 
                   id="imagen" name="imagen" accept="image/*">
            @error('imagen')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-xs mt-2 uppercase tracking-wider">Formatos: JPG, PNG, GIF • Máximo 2MB</p>
        </div>

        <!-- Botón Submit -->
        <div class="pt-6 border-t border-cyan-500/30">
            <button type="submit" class="w-full btn-primary-theme px-6 py-4 rounded-lg flex items-center justify-center space-x-3">
                <i data-feather="save" class="w-5 h-5"></i>
                <span class="font-bold uppercase tracking-wider">Actualizar Personaje</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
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

document.addEventListener('DOMContentLoaded', function() {
    feather.replace();
});
</script>
@endpush
@endsection
