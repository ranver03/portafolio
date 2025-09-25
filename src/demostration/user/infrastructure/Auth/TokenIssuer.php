<?php

namespace Src\demostration\user\infrastructure\Auth;

use App\Models\User as EloquentUser;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class TokenIssuer
{
    /**
     * Emite un token para el usuario con el email dado.
     *
     * @throws ModelNotFoundException si el usuario no existe en la base de datos.
     */
    public static function issueForEmail(string $email): string
    {
        $userModel = EloquentUser::where('email', $email)->firstOrFail();

        return $userModel->createToken('api-token')->plainTextToken;
    }
}
