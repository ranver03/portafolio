<?php
namespace Src\demostration\user\domain\value_objects;

class UserEmail{

    private string $email;

    public function __construct(string $email)
    {
        $this->email = $email;
    }

    public function value():string
    {
        return $this->email;
    }

}