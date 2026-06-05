<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistencia;

class AsistenciaController extends Controller
{
    public function update(Request $request, $id)
    {
        $asistencia = Asistencia::findOrFail($id);

        $asistencia->update([
            'estado' => $request->estado
        ]);

        return back()->with('success', 'Asistencia actualizada');
    }

    public function destroy($id)
    {
        Asistencia::findOrFail($id)->delete();

        return back()->with('success', 'Asistencia eliminada');
    }
}