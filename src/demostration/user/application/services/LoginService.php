<?php

namespace Src\demostration\user\application\services;

use Src\demostration\user\application\exception\InvalidCredentialsException;
use Src\demostration\user\application\Exception\UserInactiveException;
use Src\demostration\user\domain\entities\User;
use Src\demostration\user\domain\repositories\UserRepositoryInterface;

class LoginService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute(string $email, string $password): User
    {
        $user = $this->userRepository->findByEmail($email);
        if (!$user || !$user->credentials()->checkPassword($password)) {
            throw new InvalidCredentialsException();
        }

        if (!$user->status()->isActive()) {
            throw new UserInactiveException();
        }
        return $user;
    }
}