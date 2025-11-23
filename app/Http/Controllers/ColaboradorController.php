<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaborador;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaActividad;

class ColaboradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $colaboradores = Auth::user()
            ->colaboradores()
            ->orderBy('nombre_completo')
            ->get();

        return view('colaboradores.index', [
            'colaboradores' => $colaboradores
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('colaboradores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'puesto'          => 'required|string|max:255',
            'email'           => 'nullable|email|max:255|unique:colaboradores,email',
            'telefono'        => 'nullable|string|max:20',
        ]);

        Auth::user()->colaboradores()->create($validatedData);

        $request->user()->notify(new NuevaActividad(
            "Nuevo colaborador registrado en el directorio: {$request->nombre_completo}",
            route('colaboradores.index')
        ));

        return redirect()->route('colaboradores.index')
            ->with('success', '¡Colaborador registrado exitosamente!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $colaborador = Auth::user()->colaboradores()->findOrFail($id);

        return view('colaboradores.edit', [
            'colaborador' => $colaborador
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $colaborador = Auth::user()->colaboradores()->findOrFail($id);

        $validatedData = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'puesto'          => 'required|string|max:255',
            'telefono'        => 'nullable|string|max:20',
            'email'           => 'nullable|string|email|max:255|unique:colaboradores,email,' . $colaborador->id,
        ]);

        $colaborador->update($validatedData);

        $request->user()->notify(new NuevaActividad(
            "Datos actualizados del colaborador: {$colaborador->nombre_completo}",
            route('colaboradores.index')
        ));

        return redirect()->route('colaboradores.index')
            ->with('success', '¡Colaborador actualizado exitosamente!');
    }

    /**
     * Remove the specified resource.
     */
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $colaborador = Colaborador::findOrFail($id);
        if ($colaborador->user_id != Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }

        $nombre = $colaborador->nombre_completo;
        $colaborador->delete();

        request()->user()->notify(new NuevaActividad(
            "Colaborador eliminado del directorio: {$nombre}",
            '#' 
        ));
        return redirect()->route('colaboradores.index')->with('success', '¡Colaborador eliminado exitosamente!');
    }
}
