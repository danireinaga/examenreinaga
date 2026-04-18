<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicos = Medico::all();
        return view('admin.medico.index', compact('medicos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.medico.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'especialidad' => 'required|max:255',
            'telefono' => 'required|max:255',
            'foto' => 'nullable|max:255',
        ]);

        $medico = new Medico();
        $medico->nombre = $request->nombre;
        $medico->apellido = $request->apellido;
        $medico->especialidad = $request->especialidad;
        $medico->telefono = $request->telefono;
        $medico->foto = $request->foto;
        $medico->save();

        return redirect()->route('admin.medico.index')
            ->with('mensaje', 'Médico creado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medico $medico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $medico = Medico::find($id);
        return view('admin.medico.edit', compact('medico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'especialidad' => 'required|max:255',
            'telefono' => 'required|max:255',
            'foto' => 'nullable|max:255',
        ]);

        $medico = Medico::find($id);
        $medico->nombre = $request->nombre;
        $medico->apellido = $request->apellido;
        $medico->especialidad = $request->especialidad;
        $medico->telefono = $request->telefono;
        $medico->foto = $request->foto;
        $medico->save();

        return redirect()->route('admin.medico.index')
            ->with('mensaje', 'Médico actualizado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $medico = Medico::find($id);
        $medico->delete();

        return redirect()->route('admin.medico.index')
            ->with('mensaje', 'Médico eliminado exitosamente.')
            ->with('icono', 'success');
    }
}