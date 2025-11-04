<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/registersteps.css') }}">
    <title>Verificación de teléfono</title>

    <style>
        .verification-container {
            text-align: center;
        }

        .code-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }

        .code-inputs input {
            width: 40px;
            height: 45px;
            text-align: center;
            font-size: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .timer {
            font-size: 14px;
            color: red;
            margin-bottom: 15px;
        }

        .resend-btn {
            background: none;
            border: none;
            color: #0073b1;
            cursor: pointer;
            text-decoration: underline;
            margin-top: 10px;
        }

        .resend-btn:hover {
            color: #005582;
        }

        .skip-btn {
            background-color: #ccc;
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        .skip-btn:hover {
            background-color: #aaa;
        }

        .back-btn {
            background: none;
            border: none;
            color: #0073b1;
            cursor: pointer;
            text-decoration: underline;
            margin-top: 10px;
        }

        .back-btn:hover {
            color: #005582;
        }

        .error-box {
  background-color: #ffffffff;
  color: #fd0116ff;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
  margin-bottom: 20px;
}

.error-box h2 {
  margin-bottom: 10px;
}

.error-box p {
  margin-bottom: 15px;
  font-weight: bold;
}








    </style>
</head>
<body>
<header class="header">
    <a href="/">
        <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
    </a>
</header>

<div class="container verification-container">

    @if (session('twilio_error'))
    {{-- Error al enviar SMS --}}
    <div class="error-box">
        <h2>Hubo un problema</h2>
        <p>{{ session('twilio_error') }}</p>

        {{-- Reintentar ingreso del número --}}
        <form method="POST" action="{{ route('register.sendPhoneCode') }}">
            @csrf
            <input type="text" name="phone_number" placeholder="Ej. +521234567890" value="{{ old('phone_number') }}" required>
            <br><br>
            <button type="submit" class="btn-submit">Intentar de nuevo</button>
        </form>

        {{-- Verificar más tarde --}}
        <form method="POST" action="{{ route('register.verificarTelefono.luego') }}">
            @csrf
            <button type="submit" class="skip-btn">Verificar más tarde</button>
        </form>
    </div>

@elseif(!session('phone_verification_sent'))
    {{-- Paso 1: Ingreso del número --}}
    <h2>Ingresa tu número de teléfono</h2>
    <p>Tu número será usado para verificar tu cuenta.</p>

    <form method="POST" action="{{ route('register.sendPhoneCode') }}">
        @csrf
        <input type="text" name="phone_number" placeholder="Ej. +521234567890" value="{{ old('phone_number') }}" required>
        <br><br>
        <button type="submit" class="btn-submit">Continuar</button>
    </form>

    @else
        {{-- Paso 2: Verificación del código --}}
        <h2>Verifica tu número de teléfono</h2>
        <p>Hemos enviado un código de 6 dígitos a <strong>{{ session('phone_number') }}</strong>. Ingresa el código para confirmar tu número.</p>

        <form method="POST" action="{{ route('register.verificarTelefono.post') }}">
            @csrf
            <div class="code-inputs">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" name="code[]" maxlength="1" required>
                @endfor
            </div>

            <div class="timer">
                Código válido por: <span id="countdown">05:00</span>
            </div>

            <button type="submit" class="btn-submit">Verificar código</button>
        </form>

        {{-- Reenviar código --}}
        <form id="resendForm" method="POST" action="{{ route('register.resendPhoneCode') }}">
            @csrf
            <button type="button" class="resend-btn" id="resendBtn">Reenviar código</button>
        </form>

        {{-- Volver a ingresar número --}}
        <form method="POST" action="{{ route('register.phoneNumberReset') }}">
            @csrf
            <button type="submit" class="back-btn">Ingresar otro número</button>
        </form>

        {{-- Verificar más tarde --}}
        <form method="POST" action="{{ route('register.verificarTelefono.luego') }}">
            @csrf
            <button type="submit" class="skip-btn">
                Verificar más tarde
            </button>
        </form>
    @endif

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

@if(session('phone_verification_sent'))
<script>
    // --- Cuenta regresiva de 5 minutos ---
    let timeLeft = 300;
    const countdown = document.getElementById('countdown');
    const timer = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        countdown.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        timeLeft--;
        if (timeLeft < 0) {
            clearInterval(timer);
            countdown.textContent = "Código expirado";
            document.querySelector('.btn-submit').disabled = true;
        }
    }, 1000);

    // --- Enfocar automáticamente los inputs ---
    const inputs = document.querySelectorAll('.code-inputs input');
    inputs.forEach((input, i) => {
        input.addEventListener('input', () => {
            if (input.value && i < inputs.length - 1) inputs[i + 1].focus();
        });
    });

    // --- Reenviar código ---
    const resendBtn = document.getElementById('resendBtn');
    let resendCooldown = Math.max({{ session('resend_time') ? (int) now()->diffInSeconds(session('resend_time')) : 0 }}, 0);
    let resendCount = {{ session('resend_count', 0) }};

    function updateResendButton() {
        if (resendCount >= 3) {
            resendBtn.disabled = true;
            resendBtn.textContent = 'Reenvío desactivado';
        } else if (resendCooldown > 0) {
            resendBtn.disabled = true;
            resendBtn.textContent = `Reenviar disponible en ${resendCooldown}s`;
        } else {
            resendBtn.disabled = false;
            resendBtn.textContent = 'Reenviar código';
        }
    }

    updateResendButton();

    const cooldownInterval = setInterval(() => {
        if (resendCooldown > 0) {
            resendCooldown--;
            updateResendButton();
        }
    }, 1000);

    resendBtn.addEventListener('click', () => {
        document.getElementById('resendForm').submit();
    });
</script>
@endif
</body>
</html>
