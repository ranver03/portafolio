<?php
namespace Src\demostration\user\domain\value_objects;

class Username{

    private string $username;

    public function __construct(string $username)
    {
        $this->username = $username;
    }

    public function value():string
    {
        return $this->username;
    }
}