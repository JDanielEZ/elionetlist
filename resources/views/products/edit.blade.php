@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-2xl font-bold mb-6 text-gray-700">Editar Producto</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nombre del Producto</label>
            <input type="text" name="name" required class="w-full border border-gray-300 px-3 py-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" value="{{ old('name', $product->name) }}">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Precio Unitario</label>
            <input type="number" step="0.01" name="price" required class="w-full border border-gray-300 px-3 py-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" value="{{ old('price', $product->price) }}">
            @error('price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300 font-bold transition">Cancelar</a>
            <button type="submit" class="px-5 py-2.5 text-white bg-blue-600 rounded-lg hover:bg-blue-700 font-bold transition shadow-sm">Actualizar Producto</button>
        </div>
    </form>
</div>
@endsection