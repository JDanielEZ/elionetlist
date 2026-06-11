<?php

namespace App\Http\Controllers;

use App\Models\CustomList;
use Illuminate\Http\Request;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;

class ExcelImportController extends Controller
{
    public function import(Request $request, CustomList $customList)
    {
        // Validamos que el archivo sea estrictamente Excel (.xlsx o .xls)
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new ProductsImport($customList), $request->file('excel_file'));

        return redirect()->route('custom_lists.show', $customList->id)->with('success', 'Excel importado correctamente.');
    }

    public function downloadTemplate()
    {
        // Ahora buscamos en la carpeta public, que NativePHP sí empaqueta estáticamente
        $path = public_path('plantilla_productos.xlsx');

        if (!file_exists($path)) {
            return abort(404, 'El archivo de plantilla no se encuentra en la carpeta public/');
        }

        // Descarga directa del archivo Excel nativo
        return response()->download($path, 'plantilla_productos.xlsx');
    }
}