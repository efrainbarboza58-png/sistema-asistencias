<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;
use App\Models\Alumno;

class DashboardController extends Controller
{
    public function index()
    {
        $grupos = Grupo::withCount('alumnos')->get();

        return view('dashboard', compact('grupos'));
    }

    public function storeAlumno(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'curp' => 'required',
            'grupo_id' => 'required'
        ]);

        $curp = strtoupper($request->curp);

        $sexo = ($curp[10] === 'H') ? 'Hombre' : 'Mujer';

        $fecha = substr($curp, 4, 6);
        $anio = substr($fecha, 0, 2);
        $mes = substr($fecha, 2, 2);
        $dia = substr($fecha, 4, 2);

        $anio = ($anio > date('y')) ? "19$anio" : "20$anio";

        $fecha_nacimiento = "$anio-$mes-$dia";

        Alumno::create([
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'curp' => $curp,
            'sexo' => $sexo,
            'fecha_nacimiento' => $fecha_nacimiento,
            'grupo_id' => $request->grupo_id
        ]);

        return back()->with('success', 'Alumno agregado correctamente');
    }
}