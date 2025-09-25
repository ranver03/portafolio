<?php

namespace Src\demostration\user\application\UsesCases\Auth\LoginUser;

use Src\Contexts\User\Domain\Services\AuthDomainService; // Tu servicio de dominio de autenticación
use Illuminate\Support\Facades\Auth; // Todavía usas la autenticación de Laravel para el logueo de sesión
use Src\demostration\user\application\exception\InvalidCredentialsException;
use Src\demostration\user\application\exception\UserInactiveException;
use Src\demostration\user\domain\repositories\UserRepositoryInterface;

class LoginUserHandler
{
    //private AuthDomainService $authDomainService; // Si tienes un servicio de dominio para la lógica de autenticación

    public function __construct(
        private UserRepositoryInterface $userRepository,
        //AuthDomainService $authDomainService // Inyecta tus servicios de dominio
    ) {
        //$this->authDomainService = $authDomainService;
    }

    public function handle(LoginUserCommand $command): void
    {
        // Puedes usar tu repositorio para obtener el usuario si necesitas más lógica
        $user = $this->userRepository->findByEmail($command->email);

        if (!$user || !$user->credentials()->checkPassword($command->password)) {
            throw new InvalidCredentialsException();
        }

        if (!$user->status()->isActive()) {
            throw new UserInactiveException();
        }

        // Aquí es donde tu AuthService de dominio verificaría las credenciales.
        // O si sigues usando el Auth de Laravel, puedes delegar ahí.
        if (!Auth::attempt(['email' => $command->email, 'password' => $command->password], $command->remember)) {
            throw new InvalidCredentialsException('Las credenciales proporcionadas no son correctas.');
        }

        // O si tu AuthDomainService maneja la autenticación y devuelve el usuario
        // $authenticatedUser = $this->authDomainService->authenticate($command->email, $command->password, $command->remember);
        // if (!$authenticatedUser) {
        //     throw new InvalidCredentialsException('Las credenciales proporcionadas no son correctas.');
        // }

        // Puedes disparar eventos de dominio si es necesario
        // event(new UserLoggedIn($authenticatedUser));
    }
}
