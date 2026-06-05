<!DOCTYPE html>
<html>
<head>
<title>Grupo</title>

<style>
body { font-family: Arial; background:#f4f6f8; }

.container { width:90%; margin:auto; }

table {
    width:100%;
    background:white;
    border-collapse: collapse;
    margin-top:20px;
}

th, td {
    padding:10px;
    border-bottom:1px solid #ddd;
}

th {
    background:black;
    color:white;
}

.card {
    background:white;
    padding:20px;
    margin-top:20px;
    border-radius:10px;
}

select, input {
    padding:8px;
}
button {
    padding:10px;
    background:black;
    color:white;
}
a {
    display:inline-block;
    margin-top:10px;
    background:gray;
    color:white;
    padding:8px 12px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<a href="/">⬅ Regresar</a>

<h1>Grupo {{ $grupo->semestre }}{{ $grupo->grupo }}</h1>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/grupo/asistencia">
@csrf

<input type="hidden" name="grupo_id" value="{{ $grupo->id }}">

<label>Fecha:</label>
<input type="date" name="fecha" max="{{ date('Y-m-d') }}" required>

<table>
<tr>
<th>Alumno</th>
<th>Estado</th>
</tr>

@foreach($alumnos as $alumno)
<tr>
<td>
{{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }} {{ $alumno->nombre }}
</td>

<td>
<select name="asistencia[{{ $alumno->id }}]">
<option value="presente">Presente</option>
<option value="ausente">Ausente</option>
<option value="retardo">Retardo</option>
</select>
</td>
</tr>
@endforeach

</table>

<button type="submit">Confirmar asistencia</button>

</form>

<br>

<a href="/grupo/{{ $grupo->id }}/historial">Ver historial</a>

</div>

</body>
</html>