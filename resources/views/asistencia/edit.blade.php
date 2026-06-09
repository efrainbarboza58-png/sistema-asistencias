<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial de Asistencia</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
    padding: 20px;
}

.container {
    width: 95%;
    margin: auto;
}

.card {
    background: white;
    padding: 20px;
    margin-top: 20px;
    border-radius: 12px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

th {
    background: black;
    color: white;
}

select, button {
    padding: 6px;
}

.btn {
    padding: 6px 10px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    display: inline-block;
}

.edit {
    background: orange;
}

.delete {
    background: red;
}

.presente { background: #d4f8d4; }
.retardo { background: #fff6b3; }
.ausente { background: #ffd6d6; }
</style>
</head>

<body>

<div class="container">

<a href="/grupo/{{ $grupo->id }}" class="btn" style="background:gray;">⬅ Regresar</a>

<h1>📊 Historial de Asistencia</h1>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<div class="card">

<form method="GET">
    <input type="date" name="inicio">
    <input type="date" name="fin">
    <button>Buscar</button>
</form>

</div>

<div class="card">

<table>
<tr>
    <th>Alumno</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

@foreach($asistencias as $a)

@php
$color = $a->estado == 'presente'
    ? 'presente'
    : ($a->estado == 'retardo' ? 'retardo' : 'ausente');
@endphp

<tr class="{{ $color }}">

    <td>
        {{ $a->alumno->apellido_paterno }}
        {{ $a->alumno->apellido_materno }}
        {{ $a->alumno->nombre }}
    </td>

    <td>{{ $a->fecha }}</td>

    <td>
        <form method="POST" action="/asistencia/{{ $a->id }}">
            @csrf
            @method('PUT')

            <select name="estado">
                <option value="presente" @selected($a->estado=='presente')>Presente</option>
                <option value="retardo" @selected($a->estado=='retardo')>Retardo</option>
                <option value="ausente" @selected($a->estado=='ausente')>Ausente</option>
            </select>

            <button class="btn edit" type="submit">Guardar</button>
        </form>
    </td>

    <td>
        <form method="POST" action="/asistencia/{{ $a->id }}">
            @csrf
            @method('DELETE')

            <button class="btn delete" type="submit">
                Eliminar
            </button>
        </form>
    </td>

</tr>

@endforeach

</table>

</div>

</div>

</body>
</html>