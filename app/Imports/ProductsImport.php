<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\CustomList;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToCollection, WithHeadingRow
{
    protected $customList;

    public function __construct(CustomList $customList)
    {
        $this->customList = $customList;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // La librería convierte automáticamente "Nombre Producto" a "nombre_producto"
            if (!isset($row['nombre_producto'])) continue;

            // Buscar si ya existe el producto en el catálogo general
            $product = Product::where('name', $row['nombre_producto'])->first();

            if (!$product) {
                // Si no existe, se registra automáticamente con su precio
                $product = Product::create([
                    'name' => $row['nombre_producto'],
                    'price' => $row['precio_unitario'] ?? 0,
                ]);
            }

            // Verificar si ya está en esta lista específica
            $existingInList = $this->customList->products()->where('product_id', $product->id)->first();
            $cantidadExcel = $row['cantidad'] ?? 1;

            if ($existingInList) {
                // Si ya existe, se actualiza la cantidad
                $this->customList->products()->updateExistingPivot($product->id, [
                    'quantity' => $cantidadExcel
                ]);
            } else {
                // Si es nuevo en la lista, se agrega
                $this->customList->products()->attach($product->id, [
                    'quantity' => $cantidadExcel
                ]);
            }
        }
    }
}