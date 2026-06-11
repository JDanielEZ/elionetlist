@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-700">Mis Listas</h2>
    <a href="{{ route('custom_lists.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-700 transition">
        + Nueva Lista
    </a>
</div>

<div class="bg-white shadow-md rounded-2xl my-6 p-6 border border-gray-100">
    @if($customLists->isEmpty())
        <div class="text-center py-8 text-gray-500">No hay listas creadas todavía. Crea una para empezar a agregar productos.</div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($customLists as $list)
                <div class="border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition bg-gray-50 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $list->title }}</h3>
                        <p class="text-gray-600 text-sm mt-2">{{ \Illuminate\Support\Str::limit($list->description, 60) }}</p>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-end">
                        <div class="text-xs text-gray-500">
                            Modificado: {{ $list->updated_at->format('d/m/Y') }}
                            
                            <div class="mt-2 flex items-center space-x-3">
                                <a href="{{ route('custom_lists.edit', $list->id) }}" class="font-semibold text-blue-500 hover:text-blue-700 transition">
                                    Editar
                                </a>
                                
                                <div id="delete-box-{{ $list->id }}" class="inline">
                                    <button type="button" onclick="showConfirm({{ $list->id }})" class="font-semibold text-red-500 hover:text-red-700 transition">
                                        Eliminar
                                    </button>
                                </div>
                                
                                <div id="confirm-box-{{ $list->id }}" class="hidden space-x-2 bg-red-100 px-2 py-1 rounded-md border border-red-200 shadow-inner">
                                    <span class="text-[11px] text-red-700 font-bold">¿Borrar?</span>
                                    <form action="{{ route('custom_lists.destroy', $list->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] bg-red-600 text-white px-2 py-0.5 rounded font-black hover:bg-red-700 transition shadow-sm">Sí</button>
                                    </form>
                                    <button type="button" onclick="hideConfirm({{ $list->id }})" class="text-[10px] text-gray-600 hover:underline font-bold">No</button>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('custom_lists.show', $list->id) }}" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-200 transition">
                            Abrir Lista &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function showConfirm(id) {
        document.getElementById('delete-box-' + id).classList.add('hidden');
        document.getElementById('confirm-box-' + id).classList.remove('hidden');
        document.getElementById('confirm-box-' + id).classList.add('flex', 'items-center');
    }
    function hideConfirm(id) {
        document.getElementById('delete-box-' + id).classList.remove('hidden');
        document.getElementById('confirm-box-' + id).classList.add('hidden');
        document.getElementById('confirm-box-' + id).classList.remove('flex', 'items-center');
    }
</script>
@endpush