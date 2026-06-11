<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        session(['last_product_url' => request()->fullUrl()]); // <-- Agregado
        // Traemos todos los productos ordenados por el más reciente
        $products = Product::orderBy('id', 'desc')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        session(['last_product_url' => request()->fullUrl()]); // <-- Agregado
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Validación estricta: nombre único y precio numérico
        $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Product $product)
    {
        session(['last_product_url' => request()->fullUrl()]); // <-- Agregado
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Validamos que sea único, exceptuando el producto actual que estamos editando
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado del sistema.');
    }
}