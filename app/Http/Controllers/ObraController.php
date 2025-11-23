<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Obra; 
use App\Models\Colaborador;
use Illuminate\Support\Facades\Mail;
use App\Mail\ColaboradorAsignado; 
use App\Mail\ColaboradorEliminado;  
use App\Notifications\NuevaActividad; 

class ObraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuario = Auth::user();
        $obras = $usuario->obras()->orderBy('created_at', 'desc')->get();
        return view('dashboard', [
            'obras' => $obras
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cantidadObras = Obra::where('user_id', Auth::id())->count();

        if ($cantidadObras >= 3) {
            return redirect()->route('planes.index')
                ->with('warning', 'Has alcanzado el límite de 3 obras gratuitas. Por favor, actualiza tu plan para crear más proyectos.');
        }

        return view('obras.create');
    }

    public function store(Request $request)
    {

        $cantidadObras = Obra::where('user_id', Auth::id())->count();
        if ($cantidadObras >= 3) {
             return redirect()->route('planes.index')
                ->with('warning', 'Límite de obras alcanzado. No se pudo crear el proyecto.');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'cliente' => 'required|string|max:255',
            'ubicacion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_estimada_termino' => 'required|date|after_or_equal:fecha_inicio', // Debe ser después o igual que el inicio
            'coste_estimado' => 'required|numeric|min:0',
        ]);

        $datosObra = $request->except('_token');
        $datosObra['user_id'] = Auth::id();

        $datosObra['coste_actual'] = 0.00;
        $datosObra['avance'] = 0;
        $datosObra['estado'] = 'En Progreso';

        Obra::create($datosObra);

        $request->user()->notify(new NuevaActividad(
            'Has creado una nueva obra: ' . $datosObra['nombre'],
            route('obras.index')
        ));

        return redirect()->route('dashboard')->with('success', '¡Obra registrada exitosamente!');
    }

/**
 * Display the specified resource.
 */
    public function show(Obra $obra)
    {
        if ($obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $colaboradores_asignados = $obra->colaboradores;
        $ids_asignados = $colaboradores_asignados->pluck('id');
        $colaboradores_disponibles = Auth::user()
            ->colaboradores()
            ->whereNotIn('id', $ids_asignados)
            ->orderBy('nombre_completo')
            ->get();

            $costos = $obra->costos()->orderBy('fecha_gasto', 'desc')->get();
            // de las fases
            $fases = $obra->fases()->orderBy('fecha_inicio', 'asc')->get();
            $documentos = $obra->documentos()->orderBy('created_at', 'desc')->get();

        return view('obras.show', [
            'obra' => $obra,
            'colaboradores_asignados' => $colaboradores_asignados,
            'colaboradores_disponibles' => $colaboradores_disponibles,
            'costos' => $costos,
            'fases' => $fases,
            'documentos' => $documentos,
        ]);
    }

    public function edit($id)
    {
        $obra = Obra::findOrFail($id);
        if ($obra->user_id !== Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        return view('obras.edit', [
            'obra' => $obra
        ]);
    }

    public function update(Request $request, $id)
    {
        $obra = Obra::findOrFail($id);

        if ($obra->user_id !== Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'cliente' => 'required|string|max:255',
            'ubicacion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_estimada_termino' => 'required|date|after_or_equal:fecha_inicio',
            'coste_estimado' => 'required|numeric|min:0',
        ]);
        
        $obra->update($validatedData);

        $request->user()->notify(new \App\Notifications\NuevaActividad(
            'Has actualizado los detalles de: ' . $obra->nombre, 
            route('obras.show', $obra)
        ));

        return redirect()->route('obras.show', $obra->id)->with('success', '¡Obra actualizada exitosamente!');
    }

    public function destroy($id)
    {

        $obra = Obra::findOrFail($id);

        if ($obra->user_id !== Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $nombreObra = $obra->nombre;
        $obra->delete();

        request()->user()->notify(new NuevaActividad(
        'Has eliminado la obra: ' . $nombreObra
    ));
        return redirect()->route('dashboard')->with('success', '¡Obra eliminada exitosamente!');
    }

    public function asignarColaborador(Request $request, Obra $obra)
    {
        if ($obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $request->validate([
            'colaborador_id' => 'required|exists:colaboradores,id'
        ]);
        if ($obra->colaboradores()->count() >= 2) {
            return back()->withErrors(['colaborador_id' => 'El límite de 2 colaboradores ya se alcanzó.']);
        }

        $obra->colaboradores()->attach($request->colaborador_id);
        $colaborador = Colaborador::find($request->colaborador_id);

        // si tiene email o no
        if ($colaborador && $colaborador->email) {
        Mail::to($colaborador->email)->send(new ColaboradorAsignado($obra, $colaborador));
    }

    $request->user()->notify(new NuevaActividad(
        "Asignaste a {$colaborador->nombre_completo} en la obra: {$obra->nombre}",
        route('obras.show', $obra)
    ));
        return back()->with('success', '¡Colaborador asignado y notificado por correo!');
    }

    public function eliminarColaborador(Obra $obra, Colaborador $colaborador)
    {
        if ($obra->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }
        $obra->colaboradores()->detach($colaborador->id);

        if ($colaborador->email) {
        Mail::to($colaborador->email)->send(new ColaboradorEliminado($obra, $colaborador));
    }
    request()->user()->notify(new NuevaActividad(
        "Quitaste a {$colaborador->nombre_completo} de la obra: {$obra->nombre}",
        route('obras.show', $obra)
    ));

        return back()->with('success', '¡Colaborador desvinculado y notificado por correo!');
    }

}