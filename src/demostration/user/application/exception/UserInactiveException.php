<?php

namespace Src\demostration\user\application\exception;

class UserInactiveException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('El usuario está inactivo y no puede autenticarse.');
    }
}