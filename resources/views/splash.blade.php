<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #111e2f; }
        .fade-in { animation: fadeIn 1s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="h-screen flex flex-col items-center justify-center fade-in">
    <img src="{{ asset('elionetlist.jpg') }}" class="w-48 h-48 mb-8 rounded-2xl shadow-2xl">
    <div class="text-white text-xl font-light tracking-widest animate-pulse">
        CARGANDO...
    </div>

    <script>
        // Redirigir a la app principal después de 2 segundos
        setTimeout(() => {
            window.location.href = "{{ route('template.index') }}";
        }, 2000);
    </script>
</body>
</html>