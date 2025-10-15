<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
<h1>Registro de Usuario</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/register">
    @csrf
    <label>Nombre:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Correo:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirmar Contraseña:</label><br>
    <input type="password" name="password_confirmation" required><br><br>

    <button type="submit">Registrar</button>
</form>
</body>
</html>
