<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Escolar</title>

<style>
body {
    font-family: Arial;
    background: #eef2f7;
    margin: 0;
}

.container {
    width: 90%;
    margin: auto;
    padding: 20px;
}

h1 {
    text-align: center;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 15px;
}

.card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 10px;
    background: #111;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}

form {
    background: white;
    padding: 20px;
    margin-top: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    background: black;
    color: white;
    border: none;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="container">

<h1>📚 Sistema de Asistencias Escolar</h1>

<div class="grid">

@foreach($grupos as $grupo)
<div class="card">
    <h3>{{ $grupo->semestre }}{{ $grupo->grupo }}</h3>
    <p>{{ $grupo->alumnos_count }} alumnos</p>

    <a class="btn" href="/grupo/{{ $grupo->id }}">Ver grupo</a>
</div>
@endforeach

</div>

<!-- FORMULARIO COMPLETO -->
<form method="POST" action="/alumno/store">
@csrf

<h2>➕ Agregar Alumno</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<input type="text" name="nombre" placeholder="Nombre" required>
<input type="text" name="apellido_paterno" placeholder="Apellido paterno" required>
<input type="text" name="apellido_materno" placeholder="Apellido materno" required>
<input type="text" name="curp" placeholder="CURP" required>

<select name="grupo_id" required>
    <option value="">Selecciona grupo</option>
    @foreach($grupos as $grupo)
        <option value="{{ $grupo->id }}">
            {{ $grupo->semestre }}{{ $grupo->grupo }}
        </option>
    @endforeach
</select>

<button>Guardar alumno</button>

</form>

</div>

</body>
</html>