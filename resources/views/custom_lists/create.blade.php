@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-700">Crear Nueva Lista</h2>

    <form action="{{ route('custom_lists.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Título de la Lista</label>
            <input type="text" name="title" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500" value="{{ old('title') }}">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Descripción (Opcional)</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('custom_lists.index') }}" class="px-4 py-2 text-gray-600 bg-gray-200 rounded hover:bg-gray-300">Cancelar</a>
            <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">Guardar Lista</button>
        </div>
    </form>
</div>
@endsection