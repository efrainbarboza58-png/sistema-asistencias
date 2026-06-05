<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Grupo;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    // Mostrar alumnos
    public function index()
{
    $alumnos = \App\Models\Alumno::with('grupo')->get();
    $grupos = \App\Models\Grupo::all();

    return view('alumnos.index', compact('alumnos', 'grupos'));
}

 public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'apellido_paterno' => 'required',
        'apellido_materno' => 'required',
        'curp' => 'required|unique:alumnos',
        'grupo_id' => 'required',
    ]);

    $curp = strtoupper($request->curp);

    // SEXO
    $sexo = ($curp[10] === 'H') ? 'Hombre' : 'Mujer';

    // FECHA NACIMIENTO CURP YYMMDD
    $fecha = substr($curp, 4, 6);

    $anio = substr($fecha, 0, 2);
    $mes = substr($fecha, 2, 2);
    $dia = substr($fecha, 4, 2);

    $anio = ($anio > date('y')) ? "19$anio" : "20$anio";

    $fecha_nacimiento = "$anio-$mes-$dia";

    \App\Models\Alumno::create([
        'nombre' => $request->nombre,
        'apellido_paterno' => $request->apellido_paterno,
        'apellido_materno' => $request->apellido_materno,
        'curp' => $curp,
        'sexo' => $sexo,
        'fecha_nacimiento' => $fecha_nacimiento,
        'grupo_id' => $request->grupo_id,
    ]);

    return back()->with('success', 'Alumno registrado correctamente');
}
}