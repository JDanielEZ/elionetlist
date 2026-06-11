<?php

namespace App\Http\Controllers;

use App\Models\CustomList;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomListController extends Controller
{
    public function index()
    {
        session(['last_list_url' => request()->fullUrl()]);
        $customLists = CustomList::orderBy('updated_at', 'desc')->get();
        return view('custom_lists.index', compact('customLists'));
    }

    public function create()
    {
        return view('custom_lists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        CustomList::create($request->all());
        return redirect()->route('custom_lists.index')->with('success', 'Lista creada exitosamente.');
    }

    public function show(CustomList $customList)
    {
        session(['last_list_url' => request()->fullUrl()]);
        
        // 1. Cargar productos ordenados alfabéticamente por defecto
        $customList->load(['products' => function ($query) {
            $query->orderBy('name', 'asc');
        }]);
        
        // 2. Calcular totales generales para mostrar arriba
        $grandTotal = $customList->products->sum(function($product) {
            return $product->price * $product->pivot->quantity;
        });
        $totalProducts = $customList->products->count();
        
        $allProducts = \App\Models\Product::orderBy('name')->get();
        
        return view('custom_lists.show', compact('customList', 'allProducts', 'grandTotal', 'totalProducts'));
    }

    public function manageProducts(Request $request, CustomList $customList)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $existingProduct = $customList->products()->where('product_id', $request->product_id)->first();

        // 1. Si la petición viene desde la tabla (detectamos el campo 'is_update')
        if ($request->has('is_update')) {
            if ($existingProduct) {
                $customList->products()->updateExistingPivot($request->product_id, [
                    'quantity' => $request->quantity
                ]);
                return redirect()->route('custom_lists.show', $customList->id)->with('success', 'Cantidad del producto actualizada.');
            }
        }

        // 2. Si viene del formulario superior (agregar nuevo), bloqueamos duplicados
        if ($existingProduct) {
            return redirect()->route('custom_lists.show', $customList->id)->with('error', 'El producto seleccionado ya se encuentra en esta lista.');
        }

        // 3. Si no existe en la lista, lo agregamos normalmente
        $customList->products()->attach($request->product_id, [
            'quantity' => $request->quantity
        ]);

        return redirect()->route('custom_lists.show', $customList->id)->with('success', 'Producto agregado a la lista.');
    }

    public function removeProduct(CustomList $customList, \App\Models\Product $product)
    {
        $customList->products()->detach($product->id);
        return redirect()->route('custom_lists.show', $customList->id)->with('success', 'Producto quitado de la lista.');
    }

    public function edit($id) 
    { 
        session(['last_list_url' => request()->fullUrl()]); 
        $customList = CustomList::findOrFail($id);
        return view('custom_lists.edit', compact('customList')); 
    }

    public function update(Request $request, $id) 
    { 
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $customList = CustomList::findOrFail($id);
        $customList->update($request->all()); 
        return redirect()->route('custom_lists.index')->with('success', 'Información de la lista actualizada.');
    }
    
    public function destroy($id) { 
        $customList = CustomList::findOrFail($id);
        $customList->delete(); 
        return redirect()->route('custom_lists.index')->with('success', 'Lista eliminada correctamente.');
    }

    public function exportPdf(CustomList $customList)
    {
        // 4. Asegurar el orden alfabético y cálculo de total también para el PDF
        $customList->load(['products' => function ($query) {
            $query->orderBy('name', 'asc');
        }]);
        
        $grandTotal = $customList->products->sum(function($product) {
            return $product->price * $product->pivot->quantity;
        });

        $template = \App\Models\ReportTemplate::first();
        
        $pdf = Pdf::loadView('custom_lists.pdf', compact('customList', 'template', 'grandTotal'));
        return $pdf->download('Reporte_Lista_' . $customList->id . '.pdf');
    }
}