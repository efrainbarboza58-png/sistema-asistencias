<!DOCTYPE html>
<html>
<head>
    <title>Asistencia</title>
</head>
<body>

<h2>Asistencia del grupo</h2>

<a href="/">⬅ Regresar</a>

<hr>

<table border="1">
    <tr>
        <th>Alumno</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>

@foreach($alumnos as $alumno)
<tr>
    <td>
        {{ $alumno->apellido_paterno }}
        {{ $alumno->apellido_materno }}
        {{ $alumno->nombre }}
    </td>

    <td>
        {{ $alumno->estado ?? 'Sin asistencia' }}
    </td>

    <td>
        <a href="/asistencias/editar/{{ $alumno->id }}">Editar</a>
    </td>
</tr>
@endforeach

</table>

</body>
</html>