<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME', 'Mi App de Escritorio') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans min-h-screen">

    <nav style="background-color: #111e2f;" class=" text-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('elionetlist.jpg') }}" alt="Logo" class="w-9 h-9 rounded-md object-cover">
                <h1 class="text-xl font-bold tracking-wide">ELIONETLIST</h1>
            </div>
            <div class="space-x-6">
                <a href="{{ session('last_template_url', route('template.index')) }}" 
                   class="{{ request()->routeIs('template.*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-blue-200 hover:text-white transition' }}">
                   Plantilla
                </a>
                <a href="{{ session('last_product_url', route('products.index')) }}" 
                   class="{{ request()->routeIs('products.*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-blue-200 hover:text-white transition' }}">
                   Productos
                </a>
                <a href="{{ session('last_list_url', route('custom_lists.index')) }}" 
                   class="{{ request()->routeIs('custom_lists.*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-blue-200 hover:text-white transition' }}">
                   Mis Listas
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm transition-opacity duration-500">
                {{ session('success') }}
            </div>
            
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('success-alert');
                    if(alert) {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500); // Espera a que termine la animación para borrarlo del HTML
                    }
                }, 3000);
            </script>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>