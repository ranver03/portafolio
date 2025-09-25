<?php

namespace Src\demostration\user\domain\entities;

use Src\demostration\user\domain\value_objects\UserEmail;
use Src\demostration\user\domain\value_objects\Username;
use Src\demostration\user\domain\value_objects\UserStatus;
use DateTimeImmutable;

class User
{
    public function __construct(
        private Username $username,
        private UserEmail $email,
        private UserStatus $status,
        private Credentials $credentials,
        private DateTimeImmutable $createdAt
    ) {}

    public function authenticate(string $plainPassword): bool
    {
        return $this->credentials->checkPassword($plainPassword);
    }

    // Getters opcionales si los necesitas
    public function username(): Username
    {
        return $this->username;
    }

    public function email(): UserEmail
    {
        return $this->email;
    }

    public function status():UserStatus
    {
        return $this->status;
    }

    public function credentials():Credentials
    {
        return $this->credentials;
    }
}
