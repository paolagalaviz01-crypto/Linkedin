<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Twilio\Rest\Client;


class RegisterStepsController extends Controller
{

    /** 
     * STEP 1: Email & Password
     */
    public function step1()
    {
        return view('auth.register');
    }

    public function postStep1(Request $request)
    {
        $request->validate([
        'email' => 'required|email|unique:users,email',
        'password' => [
            'required',
            'string',
            'min:6',
            'max:20',
            'regex:/[A-Z]/',       // Al menos una mayúscula
            'regex:/[0-9]/',       // Al menos un número
            'regex:/[!@#$%^&*()_+\-=\[\]{};\'":\\|,.<>\/?]/', // Al menos un carácter especial
            function ($attribute, $value, $fail) {
                // Validar secuencias numéricas de 3 o más
                for ($i = 0; $i < strlen($value) - 2; $i++) {
                    $seq = substr($value, $i, 3);
                    if (is_numeric($seq) && ((int)$seq[0] + 1 == (int)$seq[1]) && ((int)$seq[1] + 1 == (int)$seq[2])) {
                        $fail('La contraseña no puede contener secuencias de números como 123, 456, etc.');
                    }
                }
            },
        ],
    ], [
        'password.regex' => 'La contraseña debe tener al menos una mayúscula, un número y un carácter especial.',
    ]);

    session([
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('register.step2');
    }

    /** 
     * STEP 2: Name & Lastname
     */
    public function step2()
    {
        return view('auth.registername');
    }

    public function postStep2(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'lastname' => 'required',
        ]);

        session([
            'name' => $request->name,
            'lastname' => $request->lastname,
        ]);

        return redirect()->route('register.step3');
    }

    /** 
     * STEP 3: Student or Professional
     */
    public function step3()
    {
        return view('auth.registerestudiante');
    }

    public function postStep3(Request $request)
    {
        if ($request->tipo === 'student') {
            $request->validate([
                'institution' => 'required',
                'career' => 'required',
                'older_than_16' => 'required',
            ]);

            if ($request->older_than_16 === 'no') {
                $request->validate(['birth_date' => 'required|date']);
                session(['birth_date' => $request->birth_date]);
            }

            session([
                'tipo' => 'student',
                'institution' => $request->institution,
                'career' => $request->career,
            ]);

            return redirect()->route('register.confirmacion');

        } else {
            $request->validate([
                'last_position' => 'required',
            ]);

            session([
                'tipo' => 'professional',
                'last_position' => $request->last_position,
            ]);

            return redirect()->route('register.step4');
        }
    }

    /** 
     * STEP 4: Professional Data
     */
    public function step4()
    {
        return view('auth.registerprofesional');
    }

    public function postStep4(Request $request)
    {
        $request->validate([
            'work_institution' => 'required',
        ]);

        session(['work_institution' => $request->work_institution]);

        return redirect()->route('register.confirmacion');
    }

    /** 
     * STEP 5: Email Confirmation
     */
    public function confirmacion()
{
    // Si no hay código en sesión, generar uno nuevo
    if (!session()->has('verification_code')) {
        $code = rand(100000, 999999);
        session([
            'verification_code' => $code,
            'code_expires_at' => now()->addMinutes(5),
            'resend_count' => 0,
            'resend_time' => now()->addMinute(),
        ]);

        // Enviar correo con el código
        $email = session('email');
        if ($email) {
            Mail::raw("Your verification code is: $code", function ($message) use ($email) {
                $message->to($email)
                        ->subject('Verification Code');
            });
        }
    }

    return view('auth.confirmacionCorreo');
}

    /** 
     * Verify Code and Create User
     */
    public function verificarCodigo(Request $request)
    {
        $inputCode = implode('', $request->code); // convierte ['1','2','3','4','5','6'] en "123456"

              $expiresAt = session('code_expires_at');

    if (!session()->has('code_expires_at') || now()->greaterThan(session('code_expires_at'))) {
    return back()->with('error', 'El código ha expirado o no existe.');
}

            if ($inputCode != session('verification_code')) {
              return back()->with('error', 'Código incorrecto.');
            }

        // Crear usuario
        $user = User::create([
            'name' => session('name'),
            'lastname' => session('lastname', null),
            'email' => session('email'),
            'password' => session('password'),
            'institution' => session('institution', null),
            'career' => session('career', null),
            'last_position' => session('last_position', null),
            'work_institution' => session('work_institution', null),
            'email_verified_at' => Carbon::now(),
            'role' => 'member',
            'status' => 'active'
        ]);

        session(['user_id' => $user->id]);

        // Limpiar sesión
        session()->forget([
            'name', 'lastname', 'email', 'password',
            'institution', 'career', 'last_position',
            'work_institution', 'verification_code', 'code_expires_at'
        ]);

        return redirect()->route('register.verificarTelefono')->with('success', '¡Registro exitoso! Por favor, verifica tu número de teléfono.');
    }
    public function resendCode()
{
    $resendCount = session('resend_count', 0);

    if ($resendCount >= 3) {
        return back()->with('error', 'Has alcanzado el límite de reenvíos.');
    }

    // Generar un nuevo código
    $code = rand(100000, 999999);

    session([
        'verification_code' => $code,
        'code_expires_at' => now()->addMinutes(5),
        'resend_count' => $resendCount + 1,
        'resend_time' => now()->addMinute(),
    ]);

    Mail::raw("Tu nuevo código de verificación es: $code", function ($message) {
        $message->to(session('email'))
                ->subject('Nuevo código de verificación');
    });

    return back()->with('success', 'Se ha enviado un nuevo código a tu correo.');
}


    public function skipVerification(Request $request)
{
    try {
        // Verificar si el usuario ya existe
        $existingUser = \App\Models\User::where('email', session('email'))->first();

        if ($existingUser) {
            // Si el usuario ya existe, redirigir directamente a verificar teléfono
            session(['user_id' => $existingUser->id]);
            return redirect()->route('register.verificarTelefono');
        }

        // Si no existe, crear nuevo usuario
        $user = \App\Models\User::create([
            'name' => session('name'),
            'lastname' => session('lastname', null),
            'email' => session('email'),
            'password' => session('password'),
            'institution' => session('institution', null),
            'career' => session('career', null),
            'last_position' => session('last_position', null),
            'work_institution' => session('work_institution', null),
            'role' => 'member',
            'status' => 'active'
        ]);

        // Guardar id del usuario en sesión
        session(['user_id' => $user->id]);

        // Limpiar variables de sesión usadas
        session()->forget([
            'name', 'lastname', 'email', 'password',
            'institution', 'career', 'last_position', 'work_institution',
            'verification_code', 'code_expires_at', 'resend_count', 'resend_time'
        ]);

        // Redirigir a la verificación del teléfono
        return redirect()->route('register.verificarTelefono');

    } catch (\Exception $e) {
        // En caso de error inesperado, también redirigir (opcional)
        return redirect()->route('register.verificarTelefono');
    }
}


/** ------------------------- TELEFONO ------------------------- */

    // Mostrar formulario de número de teléfono (Paso 1)
    public function showPhoneNumberForm()
    {
        return view('auth.verificarTelefono'); // tu vista combinada
    }

    // Enviar código al teléfono
    public function sendPhoneCode(Request $request)
{
    $request->validate([
        'phone_number' => 'required|string|max:20',
    ]);

    $phone = $request->phone_number;
    $code  = rand(100000, 999999);

    try {
        $sid   = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $from  = env('TWILIO_PHONE_NUMBER');

        $client = new Client($sid, $token);
        $client->messages->create($phone, [
            'from' => $from,
            'body' => "Tu código de verificación es: {$code}"
        ]);

        // Si se envía correctamente:
        session([
            'phone_number' => $phone,
            'phone_verification_code' => $code,
            'phone_code_expires_at' => now()->addMinutes(5),
            'phone_verification_sent' => true,
            'resend_count' => 0,
            'resend_time' => now()->addMinute(),
        ]);

        return redirect()->route('register.verificarTelefono')
                         ->with('success', 'Se ha enviado un código de verificación a tu teléfono.');

    } catch (\Twilio\Exceptions\RestException $e) {
        // Captura tanto "Invalid 'To'" como "unverified number"
        $errorMessage = $e->getMessage();

        if (str_contains($errorMessage, 'Invalid \'To\' Phone Number') ||
            str_contains($errorMessage, 'unverified')) {

            return back()->with([
                'twilio_error' => 'No se pudo enviar el código. 
                                   Verifica que tu número esté correcto o inténtalo más tarde.',
            ])->withInput();
        }

        // Cualquier otro error inesperado
        return back()->with([
            'twilio_error' => 'Ocurrió un error al enviar el código. Intenta nuevamente.',
        ])->withInput();
    }
}


    // Mostrar formulario para verificar código (Paso 2)
    public function showVerificarTelefono()
    {
        if (!session('phone_number')) {
            return redirect()->route('register.phoneNumberForm')
                             ->with('error', 'Debes ingresar un número de teléfono primero.');
        }
        return view('auth.verificarTelefono'); 
    }

    // Verificar código ingresado
   public function verifyPhoneCode(Request $request)
{
    $request->validate([
        'code' => 'required|array|size:6',
    ]);

    $inputCode = implode('', $request->code);

    if (now()->greaterThan(session('phone_code_expires_at'))) {
        return back()->with('error', 'El código ha expirado.');
    }

    if ($inputCode != session('phone_verification_code')) {
        return back()->with('error', 'Código incorrecto.');
    }

    // Recuperar el usuario por email en sesión o autenticado
    $email = session('email'); // email guardado durante registro
    $user = $email ? User::where('email', $email)->first() : auth()->user();

    if (!$user) {
        return redirect()->route('login')->with('error', 'Usuario no encontrado.');
    }

    $user->update([
        'phone_number' => session('phone_number'),
        'phone_verified_at' => now(),
    ]);

    // Limpiar datos de sesión relacionados con el teléfono
    session()->forget([
        'phone_verification_code', 'phone_code_expires_at', 
        'resend_count', 'resend_time', 'phone_number', 'phone_verification_sent', 'user_id'
    ]);

    return redirect()->route('login')->with('success', '¡Número verificado correctamente!');
}

    // Reenviar código
    public function resendPhoneCode()
    {
        if (!session('phone_number')) {
            return back()->with('error', 'No hay número de teléfono para reenviar el código.');
        }

        $resendCount = session('resend_count', 0);
        if ($resendCount >= 3) {
            return back()->with('error', 'Has alcanzado el límite de reenvíos.');
        }

        $code = rand(100000, 999999);

        session([
            'phone_verification_code' => $code,
            'phone_code_expires_at'   => now()->addMinutes(5),
            'resend_count' => $resendCount + 1,
            'resend_time' => now()->addMinute(),
        ]);

        $sid   = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $from  = env('TWILIO_PHONE_NUMBER');

        $client = new Client($sid, $token);
        $client->messages->create(session('phone_number'), [
            'from' => $from,
            'body' => "Tu código de verificación es: {$code}"
        ]);

        return back()->with('success', 'Se ha enviado un nuevo código a tu teléfono.');
    }

    // Volver a ingresar número
    public function resetPhoneNumber()
    {
        session()->forget(['phone_number', 'phone_verification_sent', 'phone_verification_code', 'phone_code_expires_at', 'resend_count', 'resend_time']);
        return redirect()->route('register.phoneNumberForm');
    }

    // Omitir verificación
    public function skipPhoneVerification()
{
    // Recuperar usuario por email en sesión
    $email = session('email');
    $user = User::where('email', $email)->first();

    if (!$user) {
        return redirect()->route('login')
                         ->with('error', 'Usuario no encontrado.');
    }

    $user->update([
        'phone_number' => session('phone_number'),
        'phone_verified_at' => null,
    ]);

    session()->forget([
        'phone_number', 'phone_verification_code', 'phone_code_expires_at', 
        'resend_count', 'resend_time', 'phone_verification_sent'
    ]);

    return redirect()->route('login')
                     ->with('info', 'Tu número no está verificado aún. No podrás iniciar sesión con él hasta hacerlo.');
}


}
