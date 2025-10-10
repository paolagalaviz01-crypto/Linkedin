<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <header>
    <img src="img/Linkedin-Logo.png" alt="Logo de LinkedIn" class="logoizq">
  </header>

    <div class="login-container">
       
        <form action="{{ route('login.post') }}" method="POST" class="login-form">
            @csrf
            <h1>Inicia sesión</h1>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <label for="correo">Correo electrónico</label>
            <input type="email" name="correo" id="correo" placeholder="Ejemplo: admin@gmail.com" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" placeholder="Ingresa tu contraseña" required>

            <button type="submit">Iniciar sesión</button>

            <p class="small">¿Nuevo en LinkedIn? <a href="#">Únete ahora</a></p>
        </form>
    </div>
</body>
</html>
