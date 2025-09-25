<?php

namespace Src\demostration\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\demostration\user\application\exception\InvalidCredentialsException;
use Src\demostration\user\application\exception\UserInactiveException;
use Src\demostration\user\application\services\LoginService;
use Src\demostration\user\domain\Factory\CredentialsFactory;
use Src\demostration\user\domain\repositories\UserRepositoryInterface;
use Src\demostration\user\infrastructure\Auth\TokenIssuer;

final class AuthController extends Controller
{

    public function __construct(private UserRepositoryInterface $userRepository) {}

    // public function saludos(){
    //     return 'hola mundo';
    // }

    public function inicio(Request $request): JsonResponse
    {
        $email = $request->input('email');
        $password = $request->input('password');

        try {
            $credentials = CredentialsFactory::fromPassword($password);
            $service = new LoginService($this->userRepository);

            $user = $service->execute($email, $credentials->getPlaintPassword());
            //$tokenIssuer = new TokenIssuer();
            $token = TokenIssuer::issueForEmail($email);
            return response()->json([
                'message' => 'Login exitoso',
                'username' => $user->username()->value(),
                'email' =>  $user->email()->value(),
                'status' =>  $user->status()->value(),
                'token' => $token
            ]);
        } catch (InvalidCredentialsException $e) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        } catch (UserInactiveException $e) {
            return response()->json(['error' => 'Usuario inactivo'], 403);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Error inesperado' . $e->getMessage()], 500);
        }
    }
}
