<?php

namespace Src\demostration\user\application\exception;

class InvalidCredentialsException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Las credenciales proporcionadas no son válidas.');
    }
}