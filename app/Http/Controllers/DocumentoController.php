<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NuevaActividad;

class DocumentoController extends Controller
{
    public function store(Request $request, Obra $obra)
    {

        if ($obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx|max:10240',
        ]);

        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $ruta = $archivo->store('documentos', 'public');


            $obra->documentos()->create([
                'nombre' => $request->nombre,
                'ruta_archivo' => $ruta,
                'tipo_archivo' => $archivo->getClientOriginalExtension(),
            ]);

            $request->user()->notify(new NuevaActividad(
                "Nuevo documento '{$request->nombre}' subido a: {$obra->nombre}",
                route('obras.show', $obra)
            ));

            return back()->with('success', '¡Documento subido correctamente!');
        }

        return back()->withErrors(['archivo' => 'Hubo un error al subir el archivo.']);
    }

    public function destroy($id)
    {
        $documento = Documento::findOrFail($id);
        if ($documento->obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }

        if (Storage::disk('public')->exists($documento->ruta_archivo)) {
            Storage::disk('public')->delete($documento->ruta_archivo);
        }
        $obra = $documento->obra;
        $nombreDoc = $documento->nombre;
        $documento->delete();

        request()->user()->notify(new NuevaActividad(
            "Documento eliminado '{$nombreDoc}' de: {$obra->nombre}",
            route('obras.show', $obra->id)
        ));

        return back()->with('success', '¡Documento eliminado!');
    }
}
