<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Fase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaActividad;

class FaseController extends Controller
{
    public function store(Request $request, Obra $obra)
    {
        if ($obra->user_id != Auth::id()) abort(403);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $obra->fases()->create($validated);

        $request->user()->notify(new NuevaActividad(
        "Nueva fase '{$request->nombre}' planificada en: {$obra->nombre}",
        route('obras.show', $obra)
    ));

        return back()->with('success', '¡Fase planificada correctamente!');
    }

    public function update(Request $request, Fase $fase)
    {
        if ($fase->obra->user_id != Auth::id()) abort(403);

        $validated = $request->validate([
            'progreso' => 'required|integer|min:0|max:100',
            'estado' => 'required|string|in:Pendiente,En Curso,Completado,Atrasado'
        ]);

        $fase->update($validated);
        $fase->obra->update([
            'avance' => $validated['progreso']
        ]);

        $request->user()->notify(new NuevaActividad(
        "Avance actualizado en fase '{$fase->nombre}' ({$fase->progreso}%) - {$fase->obra->nombre}",
        route('obras.show', $fase->obra)
    ));

        return back()->with('success', '¡Avance actualizado!');
    }
    public function destroy(Fase $fase)
    {
        if ($fase->obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $nombreFase = $fase->nombre;
    $obra = $fase->obra;
    $fase->delete();
        request()->user()->notify(new NuevaActividad(
        "Eliminaste la fase '{$nombreFase}' de la obra: {$obra->nombre}",
        route('obras.show', $obra)
    ));
        return back()->with('success', '¡Fase eliminada correctamente!');
    }
}