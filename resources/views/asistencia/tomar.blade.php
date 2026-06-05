<!DOCTYPE html>
<html>
<head>
    <title>Tomar Asistencia</title>
</head>
<body>

<h1>Grupo: {{ $grupo->grado }}{{ $grupo->grupo }}</h1>

<form action="{{ url('asistencias/guardar') }}" method="POST">
    @csrf

    <input type="hidden" name="grupo_id" value="{{ $grupo->id }}">

    <table border="1" cellpadding="5">
        <tr>
            <th>Alumno</th>
            <th>Estado</th>
        </tr>

        @foreach($alumnos as $alumno)
        <tr>
            <td>{{ $alumno->nombre_completo }}</td>
            <td>
                <select name="asistencias[{{ $alumno->id }}]">
                    <option value="presente">Presente</option>
                    <option value="ausente">Ausente</option>
                    <option value="retardo">Retardo</option>
                </select>
            </td>
        </tr>
        @endforeach
    </table>

    <br>

    <button type="submit">Guardar Asistencia</button>
</form>

</body>
</html>