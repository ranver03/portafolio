<?php

namespace Src\demostration\user\infrastructure\mappers;

use App\Models\User as EloquentUser;
use Src\demostration\user\domain\entities\Credentials;
use Src\demostration\user\domain\entities\User;
use Src\demostration\user\domain\value_objects\UserEmail;
use Src\demostration\user\domain\value_objects\Username;
use Src\demostration\user\domain\value_objects\UserStatus;

class UserMapper
{
    public static function toDomain(EloquentUser $model): User
    {
        return new User(
            new Username($model->name),
            new UserEmail($model->email),
            new UserStatus($model->status),
            new Credentials('password', $model->password),
            new \DateTimeImmutable($model->created_at)
        );
    }

    public static function toPersistence(User $user): array
    {
        return [
            'name' => $user->username()->value(),
            'email' => $user->email()->value(),
            'status' => $user->status()->value(),
            'password' => $user->credentials()->passwordHash(),
        ];
    }

        /**
     * Convierte una Entidad de Dominio User a un Modelo Eloquent User.
     */
    public function toEloquent(User $domainUser): EloquentUser
    {
        $eloquentUser = new EloquentUser();

        // Si ya existe en la DB (para updates), podrías querer buscarlo
        // o pasar el id para el update. Para creación, es una nueva instancia.
        // if ($domainUser->id()->value() !== null) {
        //     $eloquentUser = EloquentUser::find($domainUser->id()->value()) ?? $eloquentUser;
        // }

        // $eloquentUser->id = $domainUser->id()->value();
        $eloquentUser->email = $domainUser->email()->value();
        $eloquentUser->password = $domainUser->credentials()->passwordHash(); // Asume que ya es un hash
        // $eloquentUser->name = $domainUser->name()->value();
        $eloquentUser->status = $domainUser->status()->value(); // Asume que UserStatus tiene un valor string/int
        // $eloquentUser->email_verified_at = $domainUser->emailVerifiedAt();
        // createdAt y updatedAt son manejados por Eloquent o los pasas si tu dominio los tiene

        return $eloquentUser;
    }
}