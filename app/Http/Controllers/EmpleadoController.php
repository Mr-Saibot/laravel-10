<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_documento' => 'required|unique:empleados',
            'nombres_apellidos' => 'required|string'
        ]);
        Empleado::create($request->all());
        return redirect()->route('empleados.index')->with('success', 'Empleado creado'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        $pdf = Pdf::loadView('empleados.pdf', compact('empleado'));     
        return $pdf->download("empleado_{$empleado->id}.pdf"); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        return view('empleados.create', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'numero_documento' => "required|unique:empleados,numero_documento,{$empleado->id}",
            'nombres_apellidos' => 'required|string'
        ]);
        $empleado->update($request->all());
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();     
        return redirect()->route('empleados.index')->with('success', 'Empleado eliminado'); 
    }
}
