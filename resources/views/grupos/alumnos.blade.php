<!DOCTYPE html>
<html>
<head>
    <title>Grupo</title>
</head>
<body>

<h2>Grupo {{ $grupo->semestre }}{{ $grupo->grupo }}</h2>

<a href="/">⬅ Regresar</a>

<form method="POST" action="/asistencias/guardar">
@csrf

<input type="hidden" name="grupo_id" value="{{ $grupo->id }}">

<table border="1">
<tr>
    <th>Alumno</th>
    <th>Estado</th>
</tr>

@foreach($alumnos as $alumno)
<tr>
    <td>
        {{ $alumno->apellido_paterno }}
        {{ $alumno->apellido_materno }}
        {{ $alumno->nombre }}
    </td>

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

<button type="submit">Guardar asistencia</button>

</form>

</body>
</html><!DOCTYPE html>
<html>
<head>
    <title>Alumnos del grupo</title>
</head>
<body>

<h2>Grupo {{ $grupo->semestre }}{{ $grupo->grupo }}</h2>

<a href="/">⬅ Regresar</a>

<hr>

@foreach($alumnos as $alumno)
    <p>
        {{ $alumno->apellido_paterno }}
        {{ $alumno->apellido_materno }}
        {{ $alumno->nombre }}
    </p>
@endforeach

</body>
</html>