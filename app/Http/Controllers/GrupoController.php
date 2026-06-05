<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;
use App\Models\Asistencia;
use Carbon\Carbon;

class GrupoController extends Controller
{
    public function show($id)
    {
        $grupo = Grupo::findOrFail($id);

        $alumnos = $grupo->alumnos()
            ->orderBy('apellido_paterno')
            ->get();

        return view('grupos.show', compact('grupo', 'alumnos'));
    }

    public function guardarAsistencia(Request $request)
    {
        $fecha = $request->fecha ?? Carbon::today()->toDateString();

        foreach ($request->asistencia as $alumno_id => $estado) {
            Asistencia::updateOrCreate(
                [
                    'alumno_id' => $alumno_id,
                    'fecha' => $fecha
                ],
                [
                    'grupo_id' => $request->grupo_id,
                    'estado' => $estado
                ]
            );
        }

        return back()->with('success', 'Asistencia guardada correctamente');
    }

    public function historial(Request $request, $id)
{
    $grupo = Grupo::findOrFail($id);

    $query = Asistencia::with('alumno') // 🔥 IMPORTANTE

        ->where('grupo_id', $id);

    if ($request->inicio && $request->fin) {
        $query->whereBetween('fecha', [$request->inicio, $request->fin]);
    }

    $asistencias = $query->get();

    return view('asistencia.historial', compact('grupo', 'asistencias'));
}
}