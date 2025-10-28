<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/registersteps.css') }}">
    <title>Registro - Paso 3</title>
    <script>
        // Mostrar/ocultar campos según el tipo de usuario
        function toggleFields() {
            const tipo = document.querySelector('input[name="tipo"]:checked')?.value;
            document.getElementById('student_fields').style.display = tipo === 'student' ? 'block' : 'none';
            document.getElementById('professional_fields').style.display = tipo === 'professional' ? 'block' : 'none';
        }

        function toggleAgeFields() {
            const olderThan16 = document.querySelector('input[name="older_than_16"]:checked')?.value;
            document.getElementById('birth_date_field').style.display = olderThan16 === 'no' ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <header class="header">
        <a href="/">
            <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
        </a>
    </header>

    <div class="container">
        <h2>Tu información académica o profesional</h2>

        <form method="POST" action="{{ route('register.step3') }}">
            @csrf

            <div>
                <label>¿Eres estudiante?</label>
                <div class="checkbox-container">
                    <label>
                        <input type="radio" name="tipo" value="student" onclick="toggleFields()" {{ old('tipo') === 'student' ? 'checked' : '' }}> Sí
                    </label>
                    <label>
                        <input type="radio" name="tipo" value="professional" onclick="toggleFields()" {{ old('tipo') === 'professional' ? 'checked' : '' }}> No
                    </label>
                </div>
            </div>

            <!-- Campos para estudiantes -->
            <div id="student_fields" style="display:none;">
                <div>
                    <label for="institution">Institución educativa</label>
                    <input type="text" id="institution" name="institution" value="{{ old('institution') }}">
                </div>

                <div>
                    <label for="career">Nombre de tu carrera</label>
                    <input type="text" id="career" name="career" value="{{ old('career') }}">
                </div>

                <div>
                    <label>¿Tienes más de 16 años?</label>
                    <div class="checkbox-container">
                        <label>
                            <input type="radio" name="older_than_16" value="yes" onclick="toggleAgeFields()" {{ old('older_than_16') === 'yes' ? 'checked' : '' }}> Sí
                        </label>
                        <label>
                            <input type="radio" name="older_than_16" value="no" onclick="toggleAgeFields()" {{ old('older_than_16') === 'no' ? 'checked' : '' }}> No
                        </label>
                    </div>
                </div>

                <div id="birth_date_field" style="display:none;">
                    <label for="birth_date">Fecha de nacimiento</label>
                    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                </div>
            </div>

            <!-- Campos para profesionales -->
            <div id="professional_fields" style="display:none;">
                <div>
                    <label for="last_position">Último cargo desempeñado</label>
                    <input type="text" id="last_position" name="last_position" value="{{ old('last_position') }}">
                </div>
            </div>

            <button type="submit" class="btn-submit">Continuar</button>

            <div class="small-text">
                Esta información nos ayudará a mostrarte oportunidades más relevantes.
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

    <script>
        // Inicializar la vista correcta según valores previos
        toggleFields();
        toggleAgeFields();
    </script>
</body>
</html>
