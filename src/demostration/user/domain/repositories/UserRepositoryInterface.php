<?php
namespace Src\demostration\user\domain\repositories;

use Src\demostration\user\domain\entities\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function save(User $user): void;

    public function existsByEmail(string $email): bool;
}