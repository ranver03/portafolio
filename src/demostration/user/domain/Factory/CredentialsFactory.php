<?php 

namespace Src\demostration\user\domain\Factory;

use InvalidArgumentException;
use Src\demostration\user\domain\entities\Credentials;

final class CredentialsFactory
{
    public static function fromPassword(string $plainPassword): Credentials
    {
        if (empty($plainPassword)) {
            throw new InvalidArgumentException('Password cannot be empty.');
        }

        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        return new Credentials(
            type: 'password',
            plainPassword: $plainPassword,
            passwordHash: $hash
        );
    }

    public static function fromOAuth(string $provider, string $token): Credentials
    {
        if (empty($provider) || empty($token)) {
            throw new InvalidArgumentException('OAuth provider and token are required.');
        }

        return new Credentials(
            type: 'oauth',
            oauthProvider: $provider,
            oauthToken: $token
        );
    }
}
