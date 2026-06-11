<?php

namespace App\Http\Controllers;

use App\Models\ReportTemplate;
use Illuminate\Http\Request;

class ReportTemplateController extends Controller
{
    public function index()
    {
        session(['last_template_url' => request()->fullUrl()]);
        // Obtenemos la primera configuración o la creamos vacía
        $template = ReportTemplate::firstOrCreate(['id' => 1]);
        return view('template.index', compact('template'));
    }

    public function update(Request $request)
    {
        $template = ReportTemplate::findOrFail(1);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Máximo 2MB
        ]);

        $data = $request->only(['title', 'subtitle']);

        if ($request->hasFile('logo')) {
            // Convertimos la imagen a texto Base64 para máxima portabilidad en el .exe
            $image = $request->file('logo');
            $base64 = base64_encode(file_get_contents($image->getRealPath()));
            $mime = $image->getClientMimeType();
            $data['logo'] = "data:{$mime};base64,{$base64}";
        }

        $template->update($data);

        return redirect()->route('template.index')->with('success', 'Diseño de plantilla guardado correctamente.');
    }
}