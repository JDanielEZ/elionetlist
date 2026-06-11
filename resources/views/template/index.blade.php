@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-2xl font-bold mb-2 text-gray-800">Configurar Reporte PDF</h2>
    <p class="text-gray-500 text-sm mb-6">Personaliza la cabecera que aparecerá en tus reportes PDF. Estos datos serán visibles en todas las exportaciones.</p>

    <form action="{{ route('template.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
            <label class="block text-gray-700 text-sm font-bold mb-2">Logo de la Empresa</label>
            @if($template->logo)
                <div class="mb-4 bg-white border border-gray-200 p-2 rounded flex justify-center">
                    <img src="{{ $template->logo }}" alt="Logo Actual" class="max-h-32 object-contain">
                </div>
            @endif
            <input type="file" name="logo" accept="image/png, image/jpeg" class="w-full text-sm bg-white border border-gray-300 rounded-lg cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="text-xs text-gray-500 mt-1">Sube un archivo PNG o JPG. Déjalo en blanco si deseas mantener el logo actual.</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Título Principal</label>
            <input type="text" name="title" class="w-full border border-gray-300 px-3 py-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" value="{{ old('title', $template->title) }}" placeholder="Ej: Reporte de Ventas Mensual">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Subtítulo / Descripción</label>
            <input type="text" name="subtitle" class="w-full border border-gray-300 px-3 py-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" value="{{ old('subtitle', $template->subtitle) }}" placeholder="Ej: Nombre del área o departamento responsable">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 text-white bg-blue-600 rounded-lg hover:bg-blue-700 font-bold transition shadow-sm">
                Guardar Configuración
            </button>
        </div>
    </form>
</div>
@endsection