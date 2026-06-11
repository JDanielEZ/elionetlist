<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\ReportTemplateController;

Route::get('/', function () {
    return view('splash');
});

// Rutas de Productos
Route::resource('products', ProductController::class);

// Rutas de Listas
Route::resource('custom_lists', CustomListController::class);
Route::post('custom_lists/{customList}/products', [CustomListController::class, 'manageProducts'])->name('custom_lists.products.manage');
Route::delete('custom_lists/{customList}/products/{product}', [CustomListController::class, 'removeProduct'])->name('custom_lists.products.remove');
Route::get('custom_lists/{customList}/pdf', [CustomListController::class, 'exportPdf'])->name('custom_lists.export_pdf');

// Rutas de Excel
Route::post('custom_lists/{customList}/import', [ExcelImportController::class, 'import'])->name('custom_lists.import');
Route::get('excel-template', [ExcelImportController::class, 'downloadTemplate'])->name('excel.template');

// Rutas de Plantilla
Route::get('template', [ReportTemplateController::class, 'index'])->name('template.index');
Route::put('template', [ReportTemplateController::class, 'update'])->name('template.update');