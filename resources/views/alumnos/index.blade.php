<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos</title>

    <style>
        body {
            font-family: Arial;
        }

        .container {
            width: 800px;
            margin: auto;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        button {
            padding: 10px;
            background: black;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            display: inline-block;
            padding: 8px 12px;
            background: gray;
            color: white;
            text-decoration: none;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- 🔙 BOTÓN REGRESAR -->
    <a href="/" class="btn-back">⬅ Regresar al inicio</a>

    <h1>Registro de Alumnos</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <!-- FORMULARIO -->
    <form action="{{ route('alumnos.store') }}" method="POST">
        @csrf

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

        <button type="submit">Guardar Alumno</button>
    </form>

    <hr>

    <h2>Lista de Alumnos</h2>

    <table>
        <tr>
            <th>Nombre</th>
            <th>CURP</th>
            <th>Sexo</th>
            <th>Fecha Nacimiento</th>
            <th>Grupo</th>
            <th>Acción</th>
        </tr>

        @foreach($alumnos as $alumno)
        <tr>
            <td>
                {{ $alumno->apellido_paterno }}
                {{ $alumno->apellido_materno }}
                {{ $alumno->nombre }}
            </td>

            <td>{{ $alumno->curp }}</td>
            <td>{{ $alumno->sexo }}</td>
            <td>{{ $alumno->fecha_nacimiento }}</td>

            <td>
                {{ $alumno->grupo->semestre }}{{ $alumno->grupo->grupo }}
            </td>

            <td>
                <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>