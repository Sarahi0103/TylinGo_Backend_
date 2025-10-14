@props([
    'route' => '',
    'filters' => [],
    'sortOptions' => [],
    'searchFields' => [],
    'currentFilters' => request()->all(),
    'totalResults' => 0,
    'resultText' => 'resultados'
])

<div class="glass-card p-6 mb-6">
    <form method="GET" action="{{ $route }}" id="admin-filters-form" class="space-y-6">
        
        <!-- Header with title and reset -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h3 class="text-lg font-bold text-blue-200 flex items-center">
                    <i data-feather="filter" class="w-5 h-5 mr-2"></i>
                    Filtros Avanzados
                </h3>
                <span class="px-3 py-1 bg-unsc/20 text-cyan-300 text-sm rounded-full">
                    {{ number_format($totalResults) }} {{ $resultText }}
                </span>
            </div>
            
            <div class="flex items-center space-x-2">
                <button type="button" onclick="resetFilters()" 
                        class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition flex items-center space-x-1">
                    <i data-feather="refresh-cw" class="w-4 h-4"></i>
                    <span class="text-sm">Reset</span>
                </button>
                <button type="button" onclick="toggleAdvanced()" 
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center space-x-1">
                    <i data-feather="settings" class="w-4 h-4"></i>
                    <span class="text-sm">Avanzado</span>
                </button>
            </div>
        </div>

        <!-- Basic Search Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
            
            <!-- Global Search -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-blue-300 mb-2">
                    <i data-feather="search" class="inline w-4 h-4 mr-1"></i>
                    Búsqueda Global
                    <span class="search-indicator hidden ml-2">
                        <i data-feather="loader" class="inline w-3 h-3 animate-spin text-cyan-400"></i>
                        <span class="text-xs text-cyan-400">Buscando...</span>
                    </span>
                </label>
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           value="{{ $currentFilters['search'] ?? '' }}"
                           placeholder="Buscar... (necro, NECRO, Necro - cualquier formato)"
                           class="admin-input w-full pr-10">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i data-feather="search" class="h-4 w-4 text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Quick Sort -->
            <div>
                <label class="block text-sm font-medium text-blue-300 mb-2">
                    <i data-feather="arrow-up-down" class="inline w-4 h-4 mr-1"></i>
                    Ordenar por
                </label>
                <select name="sort" class="admin-select w-full" onchange="submitFormWithPosition()">
                    <option value="">Por defecto</option>
                    @foreach($sortOptions as $value => $label)
                        <option value="{{ $value }}" {{ ($currentFilters['sort'] ?? '') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Results per page -->
            <div>
                <label class="block text-sm font-medium text-blue-300 mb-2">
                    <i data-feather="list" class="inline w-4 h-4 mr-1"></i>
                    Por página
                </label>
                <select name="per_page" class="admin-select w-full" onchange="submitFormWithPosition()">
                    @foreach([10, 25, 50, 100] as $perPage)
                        <option value="{{ $perPage }}" {{ ($currentFilters['per_page'] ?? 15) == $perPage ? 'selected' : '' }}>
                            {{ $perPage }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Advanced Filters (Initially Hidden) -->
        <div id="advanced-filters" class="space-y-4 hidden">
            
            <!-- Field-specific searches -->
            @if($searchFields)
                <div class="border-t border-unsc/20 pt-4">
                    <h4 class="text-md font-semibold text-blue-200 mb-3">Búsqueda por Campo</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($searchFields as $field => $label)
                            <div>
                                <label class="block text-sm font-medium text-blue-300 mb-1">{{ $label }}</label>
                                <input type="text" 
                                       name="field_{{ $field }}" 
                                       value="{{ $currentFilters['field_' . $field] ?? '' }}"
                                       placeholder="Filtrar por {{ strtolower($label) }}..."
                                       class="admin-input w-full">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Custom Filters -->
            @if($filters)
                <div class="border-t border-unsc/20 pt-4">
                    <h4 class="text-md font-semibold text-blue-200 mb-3">Filtros Específicos</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($filters as $filter)
                            <div>
                                <label class="block text-sm font-medium text-blue-300 mb-1">{{ $filter['label'] }}</label>
                                
                                @if($filter['type'] === 'select')
                                    <select name="{{ $filter['name'] }}" class="admin-select w-full" onchange="submitFormWithPosition()">
                                        <option value="">Todos</option>
                                        @foreach($filter['options'] as $value => $label)
                                            <option value="{{ $value }}" {{ ($currentFilters[$filter['name']] ?? '') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                
                                @elseif($filter['type'] === 'number_range')
                                    <div class="flex space-x-2">
                                        <input type="number" 
                                               name="{{ $filter['name'] }}_min" 
                                               value="{{ $currentFilters[$filter['name'] . '_min'] ?? '' }}"
                                               placeholder="Mín"
                                               step="0.01"
                                               class="admin-input w-full">
                                        <input type="number" 
                                               name="{{ $filter['name'] }}_max" 
                                               value="{{ $currentFilters[$filter['name'] . '_max'] ?? '' }}"
                                               placeholder="Máx"
                                               step="0.01"
                                               class="admin-input w-full">
                                    </div>
                                
                                @elseif($filter['type'] === 'date_range')
                                    <div class="flex space-x-2">
                                        <input type="date" 
                                               name="{{ $filter['name'] }}_from" 
                                               value="{{ $currentFilters[$filter['name'] . '_from'] ?? '' }}"
                                               class="admin-input w-full">
                                        <input type="date" 
                                               name="{{ $filter['name'] }}_to" 
                                               value="{{ $currentFilters[$filter['name'] . '_to'] ?? '' }}"
                                               class="admin-input w-full">
                                    </div>
                                
                                @elseif($filter['type'] === 'boolean')
                                    <select name="{{ $filter['name'] }}" class="admin-select w-full" onchange="submitFormWithPosition()">
                                        <option value="">Todos</option>
                                        <option value="1" {{ ($currentFilters[$filter['name']] ?? '') === '1' ? 'selected' : '' }}>Sí</option>
                                        <option value="0" {{ ($currentFilters[$filter['name']] ?? '') === '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="border-t border-unsc/20 pt-4 flex justify-between items-center">
                <div class="flex space-x-2">
                    <button type="submit" class="btn-unsc px-6 py-2 flex items-center space-x-2">
                        <i data-feather="search" class="w-4 h-4"></i>
                        <span>Aplicar Filtros</span>
                    </button>
                    <button type="button" onclick="exportResults()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition flex items-center space-x-2">
                        <i data-feather="download" class="w-4 h-4"></i>
                        <span>Exportar</span>
                    </button>
                </div>
                
                <div class="flex items-center space-x-2 text-sm text-blue-300">
                    <i data-feather="info" class="w-4 h-4"></i>
                    <span>{{ count($currentFilters) > 0 ? count($currentFilters) . ' filtro(s) activo(s)' : 'Sin filtros aplicados' }}</span>
                </div>
            </div>
        </div>

        <!-- Active Filters Display -->
        @if(count($currentFilters) > 0)
            <div class="border-t border-unsc/20 pt-4">
                <h4 class="text-sm font-medium text-blue-300 mb-2">Filtros Activos:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($currentFilters as $key => $value)
                        @if($value && !in_array($key, ['page', 'sort', 'per_page']))
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-cyan-600/20 text-cyan-300">
                                {{ ucfirst(str_replace(['_', 'field_'], [' ', ''], $key)) }}: {{ $value }}
                                <button type="button" onclick="removeFilter('{{ $key }}')" class="ml-2 hover:text-white">
                                    <i data-feather="x" class="w-3 h-3"></i>
                                </button>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </form>
</div>

@push('styles')
<style>
.admin-input {
    background-color: #334155 !important; /* slate-700 */
    border: 1px solid #64748b !important; /* slate-500 */
    color: #ffffff !important; /* white text */
    padding: 8px 12px !important;
    border-radius: 8px !important;
    font-size: 14px !important;
}

.admin-input:focus {
    background-color: #475569 !important; /* slate-600 */
    border-color: #22d3ee !important; /* cyan-400 */
    color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3) !important;
    outline: none !important;
}

.admin-input::placeholder {
    color: #94a3b8 !important; /* slate-400 */
}

.admin-select {
    background-color: #1d4ed8 !important; /* blue-700 */
    border: 1px solid #3b82f6 !important; /* blue-500 */
    color: #ffffff !important;
    padding: 8px 12px !important;
    border-radius: 8px !important;
    font-size: 14px !important;
}

.admin-select:focus {
    background-color: #2563eb !important; /* blue-600 */
    border-color: #22d3ee !important; /* cyan-400 */
    color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3) !important;
    outline: none !important;
}

.admin-select option {
    background-color: #1e40af !important; /* blue-800 */
    color: #ffffff !important;
}

.admin-select option:checked, 
.admin-select option:hover {
    background-color: #0891b2 !important; /* cyan-600 */
    color: #ffffff !important;
}

/* Smooth transitions */
.admin-input, .admin-select {
    transition: all 0.2s ease-in-out !important;
}

/* Override any external styles that might interfere */
.glass-card input[type="text"],
.glass-card input[type="number"], 
.glass-card input[type="date"],
.glass-card select {
    background-color: #334155 !important;
    color: #ffffff !important;
    border: 1px solid #64748b !important;
}

.glass-card select {
    background-color: #1d4ed8 !important;
}

/* Make sure text is visible on focus */
.glass-card input:focus,
.glass-card select:focus {
    color: #ffffff !important;
    background-color: #475569 !important;
}

/* Search indicator styling */
.search-indicator {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Loading animation */
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
@endpush

@push('scripts')
<script>
function resetFilters() {
    const currentUrl = new URL('{{ $route }}');
    // Si estamos en dashboard, agregar hash para mantener posición
    if (currentUrl.pathname.includes('dashboard')) {
        window.location.href = '{{ $route }}#productos-section';
    } else {
        window.location.href = '{{ $route }}';
    }
}

function submitFormWithPosition() {
    const form = document.getElementById('admin-filters-form');
    
    // Si estamos en dashboard, agregar hash para mantener posición
    const currentUrl = new URL(window.location);
    if (currentUrl.pathname.includes('dashboard')) {
        form.action = form.action.split('#')[0] + '#productos-section';
    }
    
    form.submit();
}

function toggleAdvanced() {
    const advanced = document.getElementById('advanced-filters');
    advanced.classList.toggle('hidden');
    
    const button = event.target.closest('button');
    const icon = button.querySelector('i');
    
    if (advanced.classList.contains('hidden')) {
        icon.setAttribute('data-feather', 'settings');
    } else {
        icon.setAttribute('data-feather', 'x');
    }
    feather.replace();
}

function removeFilter(filterName) {
    const form = document.getElementById('admin-filters-form');
    const input = form.querySelector(`[name="${filterName}"]`);
    if (input) {
        input.value = '';
        
        // Si estamos en dashboard, agregar hash para mantener posición
        const currentUrl = new URL(window.location);
        if (currentUrl.pathname.includes('dashboard')) {
            form.action = form.action + '#productos-section';
        }
        
        form.submit();
    }
}

function exportResults() {
    const form = document.getElementById('admin-filters-form');
    const exportForm = document.createElement('form');
    exportForm.method = 'GET';
    exportForm.action = '{{ $route }}/export';
    
    // Copy all current filters
    const formData = new FormData(form);
    for (let [key, value] of formData.entries()) {
        if (value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            exportForm.appendChild(input);
        }
    }
    
    document.body.appendChild(exportForm);
    exportForm.submit();
    document.body.removeChild(exportForm);
}

// Auto-submit on some fields
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let timeout;
        let isSearching = false;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            
            // Evitar múltiples búsquedas simultáneas
            if (isSearching) return;
            
            const form = this.form;
            const indicator = form.querySelector('.search-indicator');
            const searchValue = this.value.trim();
            
            // Si está vacío, buscar inmediatamente
            if (searchValue === '') {
                if (indicator) indicator.classList.remove('hidden');
                isSearching = true;
                form.submit();
                return;
            }
            
            // Mostrar indicador solo si hay texto
            if (indicator && searchValue.length > 0) {
                indicator.classList.remove('hidden');
            }
            
            // Debounce para texto - esperar a que termine de escribir
            timeout = setTimeout(() => {
                if (searchValue.length >= 2) { // Mínimo 2 caracteres para buscar
                    // Si estamos en dashboard, agregar hash para mantener posición
                    const currentUrl = new URL(window.location);
                    if (currentUrl.pathname.includes('dashboard')) {
                        form.action = form.action.split('#')[0] + '#productos-section';
                    }
                    
                    isSearching = true;
                    form.submit();
                }
            }, 800); // 800ms - más tiempo para completar la escritura
        });
        
        // Limpiar indicador cuando se enfoca el input
        searchInput.addEventListener('focus', function() {
            const indicator = this.form.querySelector('.search-indicator');
            if (indicator) {
                indicator.classList.add('hidden');
            }
            isSearching = false;
        });
        
        // Field-specific searches - más lentas
        const fieldInputs = document.querySelectorAll('input[name^="field_"]');
        fieldInputs.forEach(input => {
            let fieldTimeout;
            let fieldSearching = false;
            
            input.addEventListener('input', function() {
                clearTimeout(fieldTimeout);
                
                if (fieldSearching) return;
                
                const value = this.value.trim();
                
                fieldTimeout = setTimeout(() => {
                    if (value.length >= 3 || value === '') { // 3 caracteres mínimo para field search
                        // Si estamos en dashboard, agregar hash para mantener posición
                        const currentUrl = new URL(window.location);
                        if (currentUrl.pathname.includes('dashboard')) {
                            this.form.action = this.form.action.split('#')[0] + '#productos-section';
                        }
                        
                        fieldSearching = true;
                        this.form.submit();
                    }
                }, 1200); // 1.2 segundos para field searches
            });
            
            input.addEventListener('focus', function() {
                fieldSearching = false;
            });
        });
    }
    
    feather.replace();
});
</script>
@endpush