<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/registersteps.css') }}">
    <title>Registro - Paso 2</title>
</head>
<body>
    <header class="header">
        <a href="/">
            <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
        </a>
    </header>

    <div class="container">
        <h2>Completa tu perfil</h2>

        <form method="POST" action="{{ route('register.step2') }}">
            @csrf

            <div>
                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="lastname">Apellidos</label>
                <input type="text" id="lastname" name="lastname" value="{{ old('lastname') }}" required>
            </div>

            <button type="submit" class="btn-submit">Continuar</button>

            <div class="small-text">
                Esta información ayudará a otros profesionales a encontrarte en LinkedIn.
            </div>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>

        <div class="bottom-text">
            ¿Ya estás en LinkedIn? <a href="/login">Iniciar sesión</a>
        </div>
    </div>
</body>
</html>
