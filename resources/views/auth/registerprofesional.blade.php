<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/registersteps.css') }}">
    <title>Registro - Información Profesional</title>
</head>
<body>
    <header class="header">
        <a href="/">
            <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
        </a>
    </header>

    <div class="container">
        <h2>Tu información profesional</h2>

        <form method="POST" action="{{ route('register.step4') }}">
            @csrf

            <div>
                <label for="work_institution">Institución donde trabajas</label>
                <input type="text" id="work_institution" name="work_institution" value="{{ old('work_institution') }}" required>
            </div>

            <div>
                <label for="puesto_actual">Puesto actual o más reciente</label>
                <input type="text" id="puesto_actual" name="puesto_actual" value="{{ old('last_position') }}" required>
            </div>

            <div>
                <label for="experiencia_anios">Años de experiencia profesional</label>
                <input type="number" id="experiencia_anios" name="experiencia_anios" min="0" max="80" value="{{ old('experiencia_anios') }}">
            </div>

            <button type="submit" class="btn-submit">Continuar</button>

            <div class="small-text">
                Esta información nos permitirá ofrecerte oportunidades laborales más adecuadas a tu perfil.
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
            ¿Ya tienes una cuenta? <a href="/login">Inicia sesión</a>
        </div>
    </div>
</body>
</html>
