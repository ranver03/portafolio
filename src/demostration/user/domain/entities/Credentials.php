<?php
namespace Src\demostration\user\domain\entities;

class Credentials{
        public function __construct(
        private string $type, // 'password', 'oauth', etc.
        private ?string $plainPassword = null,
        private ?string $passwordHash = null,
        private ?string $oauthProvider = null,
        private ?string $oauthToken = null
    ) {}

    public function isPasswordBased(): bool
    {
        return $this->type === 'password';
    }

    public function checkPassword(string $plainPassword): bool
    {
        if (!$this->isPasswordBased()) {
            throw new \LogicException('Not a password-based credential');
        }

        return password_verify($plainPassword, $this->passwordHash);
    }

    public function getProvider(): ?string
    {
        return $this->oauthProvider;
    }

    public function passwordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function getPlaintPassword(): ?string
    {
        return $this->plainPassword;
    }
}