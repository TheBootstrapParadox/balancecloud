<?php

namespace App\Exceptions;

use Exception;

class InvalidUserException extends Exception
{

    private $id;
    private $username;
    private $email;

    public function __construct(string $id = null, string $username = null, string $email = null)
    {
        if ($id) {
            $this->message = "User with the ID {$id} cannot be found.";
            $this->id = $id;
            return;
        }

        if ($username) {
            $this->message = "User with the user name {$username} cannot be found.";
            $this->username = $username;
            return;
        }

        if ($email) {
            $this->message = "User with the email address {$email} cannot be found.";
            $this->email = $email;
            return;
        }

        $this->message = "No user could be found.";
        return;
    }

    public function context()
    {
        if ($this->id) return ['id'=>$this->id];
        if ($this->username) return ['username'=>$this->username];
        if ($this->email) return ['email'=>$this->email];
    }
    
    public function getStatusCode()
    {
        return Response::HTTP_NOT_FOUND;
    }
}
