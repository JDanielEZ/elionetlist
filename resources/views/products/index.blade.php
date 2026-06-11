@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-700">Inventario de Productos</h2>
    <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-700 transition">
        + Nuevo Producto
    </a>
</div>

{{-- Barra de Filtros y Búsqueda --}}
<div class="flex flex-col sm:flex-row gap-3 mb-4">
    <input type="text" id="searchInput" placeholder="Buscar producto por nombre..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
    <select id="sortSelect" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50">
        <option value="name_asc">Orden Alfabético (A-Z)</option>
        <option value="name_desc">Orden Alfabético (Z-A)</option>
        <option value="price_asc">Precio: Menor a Mayor</option>
        <option value="price_desc">Precio: Mayor a Menor</option>
    </select>
</div>

<div class="bg-white shadow-md rounded-2xl mb-6 border border-gray-100 overflow-hidden">
    <table class="min-w-full bg-white">
        <thead>
            <tr class="bg-gray-50 text-gray-600 uppercase text-xs leading-normal border-b border-gray-100">
                <th class="py-3 px-6 text-left">Nombre del Producto</th>
                <th class="py-3 px-6 text-left">Precio Unitario</th>
                <th class="py-3 px-6 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light divide-y divide-gray-100" id="tableBody">
            @foreach($products as $product)
            {{-- Añadimos las clases y data-attributes para el filtro JS --}}
            <tr class="hover:bg-gray-50 transition product-row" 
                data-name="{{ strtolower($product->name) }}" 
                data-price="{{ $product->price }}">
                
                <td class="py-3 px-6 text-left whitespace-nowrap font-medium text-gray-800">{{ $product->name }}</td>
                <td class="py-3 px-6 text-left text-gray-600">S/ {{ number_format($product->price, 2) }}</td>
                <td class="py-3 px-6 text-center flex justify-center items-center space-x-4">
                    <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold transition">Editar</a>
                    
                    <div id="delete-prod-box-{{ $product->id }}" class="inline">
                        <button type="button" onclick="showProdConfirm({{ $product->id }})" class="text-red-500 hover:text-red-700 font-semibold transition">
                            Eliminar
                        </button>
                    </div>
                    
                    <div id="confirm-prod-box-{{ $product->id }}" class="hidden space-x-2 bg-red-50 p-1 rounded-md border border-red-200">
                        <span class="text-[11px] text-red-700 font-bold">¿Borrar?</span>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] bg-red-600 text-white px-2 py-0.5 rounded font-bold hover:bg-red-700 transition">Sí</button>
                        </form>
                        <button type="button" onclick="hideProdConfirm({{ $product->id }})" class="text-[11px] text-gray-500 hover:underline font-medium">No</button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    {{-- Mensajes de estado vacío dinámicos --}}
    @if($products->isEmpty())
        <div class="text-center py-8 text-gray-500">No hay productos registrados todavía en el sistema.</div>
    @else
        <div id="no-results-msg" class="text-center py-8 text-gray-500" style="display: none;">
            No se encontraron productos que coincidan con la búsqueda.
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // --- Lógica de los botones de Eliminar ---
    function showProdConfirm(id) {
        document.getElementById('delete-prod-box-' + id).classList.add('hidden');
        document.getElementById('confirm-prod-box-' + id).classList.remove('hidden');
        document.getElementById('confirm-prod-box-' + id).classList.add('flex', 'items-center');
    }
    function hideProdConfirm(id) {
        document.getElementById('delete-prod-box-' + id).classList.remove('hidden');
        document.getElementById('confirm-prod-box-' + id).classList.add('hidden');
        document.getElementById('confirm-prod-box-' + id).classList.remove('flex', 'items-center');
    }

    // --- Lógica del Buscador y Filtros (JS Puro) ---
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const tableBody = document.getElementById('tableBody');
        const noResultsMsg = document.getElementById('no-results-msg');
        
        // Seleccionamos todas las filas de productos
        const rows = Array.from(document.querySelectorAll('.product-row'));

        function filterAndSort() {
            const searchTerm = searchInput.value.toLowerCase();
            const sortMode = sortSelect.value;
            let visibleCount = 0;

            // 1. Filtrar por búsqueda de texto
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // 2. Mostrar mensaje si la búsqueda no arroja resultados
            if (noResultsMsg) {
                noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }

            // 3. Ordenar las filas visibles
            const visibleRows = rows.filter(row => row.style.display !== 'none');
            
            visibleRows.sort((a, b) => {
                const [field, dir] = sortMode.split('_');

                if (field === 'name') {
                    const valA = a.getAttribute('data-name');
                    const valB = b.getAttribute('data-name');
                    return dir === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
                } else if (field === 'price') {
                    const valA = parseFloat(a.getAttribute('data-price'));
                    const valB = parseFloat(b.getAttribute('data-price'));
                    return dir === 'asc' ? valA - valB : valB - valA;
                }
            });

            // 4. Volver a inyectar las filas ordenadas en la tabla
            visibleRows.forEach(row => tableBody.appendChild(row));
        }

        // Ejecutar los filtros cada vez que se escriba o se cambie el selector
        if (searchInput && sortSelect) {
            searchInput.addEventListener('input', filterAndSort);
            sortSelect.addEventListener('change', filterAndSort);
            
            // Forzar un ordenamiento inicial (por si quieres que arranque en A-Z en vez de por ID)
            filterAndSort();
        }
    });
</script>
@endpush