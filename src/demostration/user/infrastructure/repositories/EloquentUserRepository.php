<?php

namespace Src\demostration\user\infrastructure\repositories;

use App\Models\User as EloquentUser;
use Src\demostration\user\domain\entities\Credentials;
use Src\demostration\user\domain\entities\User;
use Src\demostration\user\domain\repositories\UserRepositoryInterface;
use Src\demostration\user\domain\value_objects\UserEmail;
use Src\demostration\user\domain\value_objects\Username;
use Src\demostration\user\domain\value_objects\UserStatus;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        $model = EloquentUser::where('email', $email)->first();

        if (!$model) {
            return null;
        }
        return new User(
            new Username($model->name),
            new UserEmail($model->email),
            // new UserStatus($model->status),
            new UserStatus('active'),
            new Credentials(type:'password', passwordHash: $model->password),
            new \DateTimeImmutable($model->created_at)
        );
    }

    public function save(User $user): void
    {
        $model = EloquentUser::updateOrCreate(
            ['email' => $user->email()->value()],
            [
                'name' => $user->username()->value(),
                'status' => $user->status()->value(),
                'password' => $user->credentials()->passwordHash(),
            ]
        );

        $model->save();
    }

    public function existsByEmail(string $email): bool
    {
        return EloquentUser::where('email', $email)->exists();
    }
}
