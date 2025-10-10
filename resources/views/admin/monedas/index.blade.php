@extends('layouts.admin')

@section('title', 'Monedas - TylingoShop')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-4xl font-bold unsc-title mb-2">MONEDAS</h1>
        <p class="text-blue-300 uppercase tracking-wider text-sm">Gestión de monedas virtuales</p>
    </div>
    <a href="{{ route('admin.monedas.create') }}" class="btn-unsc px-6 py-3 rounded-lg flex items-center space-x-2">
        <i data-feather="plus-circle" class="w-5 h-5"></i>
        <span>NUEVA MONEDA</span>
    </a>
</div>

<!-- Barra de acciones múltiples -->
<div id="bulk-actions" class="glass-card p-4 mb-6 hidden">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <span class="text-blue-300 font-semibold" id="selected-count">0 seleccionados</span>
            <button onclick="deselectAll()" class="text-blue-400 hover:text-unsc text-sm uppercase">Deseleccionar todos</button>
        </div>
        <button onclick="deleteSelected()" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition flex items-center space-x-2">
            <i data-feather="trash-2" class="w-4 h-4"></i>
            <span>ELIMINAR SELECCIONADOS</span>
        </button>
    </div>
</div>

<div class="glass-card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-unsc/30">
                    <th class="text-left py-4 px-4">
                        <input type="checkbox" id="select-all" onclick="toggleAll(this)" 
                               class="w-4 h-4 text-unsc bg-gray-800 border-gray-600 rounded focus:ring-unsc">
                    </th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">ID</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Imagen</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Nombre</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Cantidad</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Rareza</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Precio</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Oferta</th>
                    <th class="text-left py-4 px-4 text-blue-300 uppercase text-xs tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monedas as $moneda)
                    <tr class="border-b border-unsc/10 hover:bg-unsc/10 transition">
                        <td class="py-4 px-4">
                            <input type="checkbox" class="item-checkbox w-4 h-4 text-unsc bg-gray-800 border-gray-600 rounded focus:ring-unsc" 
                                   value="{{ $moneda->id }}" onchange="updateBulkActions()">
                        </td>
                        <td class="py-4 px-4 text-blue-100 font-mono text-sm">{{ $moneda->id }}</td>
                        <td class="py-4 px-4">
                            @if($moneda->imagen_path)
                                <img src="{{ $moneda->imagen_url }}" alt="{{ $moneda->nombre }}" 
                                     class="w-16 h-16 object-cover rounded-lg border-2 border-unsc/30">
                            @else
                                <div class="w-16 h-16 bg-gray-800 rounded-lg border-2 border-unsc/30 flex items-center justify-center">
                                    <i data-feather="image" class="w-6 h-6 text-gray-600"></i>
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-blue-100 font-bold uppercase">{{ $moneda->nombre }}</div>
                            @if($moneda->etiqueta)
                                <div class="text-blue-400 text-xs mt-1">{{ $moneda->etiqueta }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-green-400 font-bold">{{ $moneda->cantidad ?? '-' }}</td>
                        <td class="py-4 px-4">
                            @if($moneda->rareza)
                                <span class="text-xs px-3 py-1 rounded-full uppercase font-bold badge-{{ $moneda->rareza }}">
                                    {{ ucfirst($moneda->rareza) }}
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-unsc font-bold">${{ number_format($moneda->precio, 2) }}</td>
                        <td class="py-4 px-4">
                            @if($moneda->es_oferta)
                                <span class="text-xs bg-red-600 px-3 py-1 rounded-full font-bold">
                                    ${{ number_format($moneda->precio_oferta, 2) }}
                                </span>
                            @else
                                <span class="text-gray-600">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.monedas.edit', $moneda) }}" 
                                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-2 rounded-lg transition">
                                    <i data-feather="edit" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.monedas.destroy', $moneda) }}" 
                                      method="POST" class="inline"
                                      onsubmit="return confirm('¿Estás seguro de eliminar esta moneda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition">
                                        <i data-feather="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center">
                            <i data-feather="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-600"></i>
                            <p class="text-blue-400 uppercase tracking-wider">No hay monedas registradas</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $monedas->links() }}
</div>

<form id="bulk-delete-form" action="{{ route('admin.monedas.bulk-delete') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="ids" id="bulk-delete-ids">
</form>

@push('scripts')
<script>
function toggleAll(source) {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = source.checked);
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    const count = checkboxes.length;
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    if (count > 0) {
        bulkActions.classList.remove('hidden');
        selectedCount.textContent = count + ' seleccionado' + (count > 1 ? 's' : '');
    } else {
        bulkActions.classList.add('hidden');
    }
    
    document.getElementById('select-all').checked = count > 0 && count === document.querySelectorAll('.item-checkbox').length;
}

function deselectAll() {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('select-all').checked = false;
    updateBulkActions();
}

function deleteSelected() {
    const selected = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('No hay elementos seleccionados');
        return;
    }
    
    if (!confirm(`¿Estás seguro de eliminar ${selected.length} moneda(s)?`)) {
        return;
    }
    
    document.getElementById('bulk-delete-ids').value = selected.join(',');
    document.getElementById('bulk-delete-form').submit();
}

document.addEventListener('DOMContentLoaded', function() {
    feather.replace();
});
</script>
@endpush
@endsection
