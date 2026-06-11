@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-700">Registrar Nuevo Producto</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nombre del Producto</label>
            <input type="text" name="name" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500" value="{{ old('name') }}">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Precio Unitario</label>
            <input type="number" step="0.01" name="price" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500" value="{{ old('price') }}">
            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('products.index') }}" class="px-4 py-2 text-gray-600 bg-gray-200 rounded hover:bg-gray-300">Cancelar</a>
            <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">Guardar Producto</button>
        </div>
    </form>
</div>
@endsection