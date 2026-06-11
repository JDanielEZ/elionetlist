@extends('layouts.app')

@section('content')

{{-- Alerta de error para productos duplicados --}}
@if(session('error'))
    <div id="error-alert" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 shadow-sm transition-opacity duration-500">
        <strong class="font-bold">¡Atención!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const errorAlert = document.getElementById('error-alert');
            if(errorAlert) {
                errorAlert.style.opacity = '0';
                setTimeout(() => errorAlert.remove(), 500);
            }
        }, 3500); // Desaparece después de 3.5 segundos
    </script>
@endif

<div class="mb-6 flex justify-between items-start">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">{{ $customList->title }}</h2>
        <p class="text-gray-600">{{ $customList->description }}</p>
    </div>
    <a href="{{ route('custom_lists.index') }}" class="text-blue-600 hover:underline font-medium">&larr; Volver a mis listas</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    
    <div class="flex flex-col gap-6 lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 z-50">
            <h3 class="text-lg font-bold mb-4 border-b border-gray-100 pb-2 text-gray-700">Agregar Producto</h3>
            <form action="{{ route('custom_lists.products.manage', $customList->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2 text-gray-700">Seleccionar Producto</label>
                    <select id="product-select" name="product_id" required class="w-full border border-gray-200 rounded-lg">
                        <option value="" disabled selected>-- Escribe o elige un producto --</option>
                        @foreach($allProducts as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} (S/ {{ number_format($prod->price, 2) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-bold mb-2 text-gray-700">Cantidad a vender</label>
                    <input type="number" name="quantity" min="1" value="1" required class="w-full border border-gray-200 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-2.5 rounded-lg hover:bg-green-700 transition shadow-sm">
                    Agregar a la Lista
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2 mb-4">
                <h3 class="text-lg font-bold text-gray-700">Gestión Masiva</h3>
                <a href="{{ route('excel.template') }}" class="text-xs text-blue-600 hover:text-blue-800 underline font-medium">
                    Descargar Plantilla
                </a>
            </div>
            <form action="{{ route('custom_lists.import', $customList->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2 text-gray-700">Importar Excel (.xlsx, .xls)</label>
                    <input type="file" name="excel_file" accept=".xlsx, .xls" required class="w-full border border-gray-200 p-2 rounded-lg text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition shadow-sm">
                    Importar Productos
                </button>
            </form>
            <div class="mt-6 pt-6 border-t border-gray-100">
                <a href="{{ route('custom_lists.export_pdf', $customList->id) }}" class="flex justify-center items-center w-full bg-red-600 text-white font-bold py-2.5 rounded-lg hover:bg-red-700 transition shadow-sm">
                    Exportar Reporte a PDF
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 h-full flex flex-col">
        
        {{-- Cabecera con Total y Contador --}}
        <div class="flex justify-between items-end mb-4 border-b border-gray-100 pb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-700">
                    Detalle de la Lista 
                    <span class="text-sm font-normal text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full ml-1" id="product-counter">{{ $totalProducts }} prod.</span>
                </h3>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Final</p>
                <p class="text-2xl font-black text-blue-700">S/ <span id="grand-total-display">{{ number_format($grandTotal, 2) }}</span></p>
            </div>
        </div>

        {{-- Barra de Filtros y Búsqueda --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <input type="text" id="searchInput" placeholder="Buscar producto por nombre..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <select id="sortSelect" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50">
                <option value="name_asc">Orden Alfabético (A-Z)</option>
                <option value="name_desc">Orden Alfabético (Z-A)</option>
                <option value="price_asc">Precio: Menor a Mayor</option>
                <option value="price_desc">Precio: Mayor a Menor</option>
                <option value="qty_asc">Cantidad: Menor a Mayor</option>
                <option value="qty_desc">Cantidad: Mayor a Menor</option>
                <option value="sub_asc">Subtotal: Menor a Mayor</option>
                <option value="sub_desc">Subtotal: Mayor a Menor</option>
            </select>
        </div>
        
        {{-- Contenedor de la tabla con Scroll y Alto Máximo --}}
        <div class="overflow-auto max-h-[450px] flex-1 border border-gray-100 rounded-lg relative">
            <table class="min-w-full text-sm text-left" id="productsTable">
                {{-- sticky top-0 z-10 mantiene la cabecera fija al hacer scroll --}}
                <thead class="text-gray-600 uppercase text-xs sticky top-0 z-10 shadow-sm">
                    <tr>
                        <th class="py-3 px-4 w-10 text-center bg-gray-100">#</th>
                        <th class="py-3 px-4 bg-gray-100">Producto</th>
                        <th class="py-3 px-4 bg-gray-100">Precio Un.</th>
                        <th class="py-3 px-4 text-center bg-gray-100">Cant.</th>
                        <th class="py-3 px-4 text-right bg-gray-100">Subtotal</th>
                        <th class="py-3 px-4 text-center bg-gray-100">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="tableBody">
                    @forelse($customList->products as $item)
                        @php 
                            $subtotal = $item->price * $item->pivot->quantity;
                        @endphp
                        {{-- Data attributes para el filtrado con JS --}}
                        <tr class="hover:bg-gray-50 transition product-row" 
                            data-name="{{ strtolower($item->name) }}" 
                            data-price="{{ $item->price }}" 
                            data-qty="{{ $item->pivot->quantity }}" 
                            data-sub="{{ $subtotal }}">
                            
                            <td class="py-3 px-4 text-center text-gray-400 font-medium row-number">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-medium text-gray-800 product-name-display">{{ $item->name }}</td>
                            <td class="py-3 px-4 text-gray-600">S/ {{ number_format($item->price, 2) }}</td>
                            
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('custom_lists.products.manage', $customList->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->id }}">
                                    <input type="hidden" name="is_update" value="1">
                                    
                                    <input type="number" name="quantity" value="{{ $item->pivot->quantity }}" min="1" 
                                           class="w-16 border border-gray-300 rounded text-center py-1 focus:ring-2 focus:ring-blue-400 outline-none transition"
                                           onchange="this.form.submit()">
                                </form>
                            </td>

                            <td class="py-3 px-4 text-right font-bold text-gray-800">S/ {{ number_format($subtotal, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('custom_lists.products.remove', [$customList->id, $item->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded transition" title="Quitar">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRow">
                            <td colspan="6" class="py-12 text-center text-gray-500">No hay productos en esta lista.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inicializar buscador
        new TomSelect("#product-select", {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "-- Escribe o elige un producto --",
        });

        // Lógica de Filtros Dinámicos
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const tableBody = document.getElementById('tableBody');
        const rows = Array.from(document.querySelectorAll('.product-row'));

        function updateNumerationAndTotal() {
            let visibleCount = 0;
            let currentTotal = 0;

            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    visibleCount++;
                    row.querySelector('.row-number').textContent = visibleCount;
                    currentTotal += parseFloat(row.getAttribute('data-sub'));
                }
            });

            document.getElementById('product-counter').textContent = visibleCount + ' prod.';
            // Actualizar total (formato básico)
            document.getElementById('grand-total-display').textContent = currentTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        function filterAndSort() {
            const searchTerm = searchInput.value.toLowerCase();
            const sortMode = sortSelect.value;

            // 1. Filtrar
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // 2. Ordenar
            const visibleRows = rows.filter(row => row.style.display !== 'none');
            
            visibleRows.sort((a, b) => {
                let valA, valB;
                const [field, dir] = sortMode.split('_');

                if (field === 'name') {
                    valA = a.getAttribute('data-name');
                    valB = b.getAttribute('data-name');
                    return dir === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
                } else {
                    valA = parseFloat(a.getAttribute(`data-${field}`));
                    valB = parseFloat(b.getAttribute(`data-${field}`));
                    return dir === 'asc' ? valA - valB : valB - valA;
                }
            });

            // Re-inyectar en el DOM
            visibleRows.forEach(row => tableBody.appendChild(row));
            
            // Re-enumerar y sumar
            updateNumerationAndTotal();
        }

        searchInput.addEventListener('input', filterAndSort);
        sortSelect.addEventListener('change', filterAndSort);
    });
</script>
@endpush