<?php

namespace Src\demostration\user\domain\value_objects;

class UserStatus{

    private const VALID_STATUSES = [
        'active',
        'inactive',
        'pending',
        'banned',
        'deleted'
    ];
    

    public function __construct(private string $value)
    {
        if(!in_array($value, self::VALID_STATUSES,true))
        {
            throw new \InvalidArgumentException("Invalid user status: {$value}");
        }
    }

    // Métodos de fábrica
    public static function active(): self
    {
        return new self('active');
    }

    public static function inactive(): self
    {
        return new self('inactive');
    }

    public static function pending(): self
    {
        return new self('pending');
    }

    public static function banned(): self
    {
        return new self('banned');
    }

    public static function deleted(): self
    {
        return new self('deleted');
    }

    // Comparación
    public function equals(UserStatus $other): bool
    {
        return $this->value === $other->value;
    }

    // Métodos de ayuda
    public function isActive(): bool
    {
        return $this->equals(self::active());
    }

    public function isInactive(): bool
    {
        return $this->equals(self::inactive());
    }

    public function isPending(): bool
    {
        return $this->equals(self::pending());
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}