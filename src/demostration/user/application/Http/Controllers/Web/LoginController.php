<?php

namespace Src\demostration\user\application\Http\Controllers\Web;

use App\Http\Controllers\Controller; // Asumiendo que tu base Controller está aquí
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Src\demostration\user\application\exception\InvalidCredentialsException;
// use Src\Contexts\User\Domain\Exceptions\InvalidCredentialsException; // Tu excepción de dominio
use Src\demostration\user\application\UsesCases\Auth\LoginUser\LoginUserCommand;
use Src\demostration\user\application\UsesCases\Auth\LoginUser\LoginUserHandler;
use Throwable;

class LoginController extends Controller
{

    public function __construct(private LoginUserHandler $loginUserHandler)
    {
    }

    /**
     * Muestra el formulario de login (vista de Inertia).
     */
    public function create()
    {
        // Puedes pasar props aquí si son necesarios para la vista React
        return Inertia::render('auth/login', [
            'canResetPassword' => (bool) config('auth.passwords.users.expire'),
            'status' => session('status'),
        ]);
    }

    /**
     * Maneja una solicitud de autenticación entrante.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ]);

        try {
            // Ejecuta tu Use Case/Command para loguear al usuario
            $this->loginUserHandler->handle(
                new LoginUserCommand(
                    $request->input('email'),
                    $request->input('password'),
                    (bool) $request->input('remember')
                )
            );

            // Si la autenticación es exitosa, regenera la sesión de Laravel
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));

        } catch (InvalidCredentialsException $e) {
            // Maneja tus excepciones de dominio y las traduce a errores para Inertia
            return back()->withErrors(['email' => $e->getMessage() ?? 'Las credenciales proporcionadas son incorrectas.']);
        } catch (Throwable $e) {
            // Manejo de errores genéricos
            // Considera loguear el error
            return back()->withErrors(['email' => 'Ocurrió un error inesperado. Por favor, inténtalo de nuevo.']);
        }
    }

    /**
     * Destruye la sesión de autenticación (logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout(); // Usar la autenticación de Laravel para el logout es común

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}