<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Costo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaActividad;

class CostoController extends Controller
{
    public function store(Request $request, Obra $obra)
    {
        if ($obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $validatedData = $request->validate([
            'descripcion' => 'required|string|max:255',
            'categoria' => 'required|string|max:50',
            'cantidad' => 'required|numeric|min:0.01',
            'unidad' => 'required|string|max:50',
            'precio_unitario' => 'required|numeric|min:0',
            'fecha_gasto' => 'required|date',
        ]);
        // calcula automaticamente
        $monto_total = $validatedData['cantidad'] * $validatedData['precio_unitario'];
        $obra->costos()->create([
            'descripcion' => $validatedData['descripcion'],
            'categoria' => $validatedData['categoria'],
            'cantidad' => $validatedData['cantidad'],
            'unidad' => $validatedData['unidad'],
            'precio_unitario' => $validatedData['precio_unitario'],
            'monto_total' => $monto_total, // Guardamos el cálculo
            'fecha_gasto' => $validatedData['fecha_gasto'],
        ]);
        $obra->increment('coste_actual', $monto_total);

        $request->user()->notify(new NuevaActividad(
            "Nuevo gasto de $" . number_format($monto_total, 2) . " ({$request->descripcion}) en: {$obra->nombre}",
            route('obras.show', $obra)
        ));
        return back()->with('success', '¡Gasto registrado y presupuesto actualizado!');
    }
}
