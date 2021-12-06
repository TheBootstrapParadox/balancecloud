<?php

namespace App\Exceptions;

use Exception;

class BadEmailAddressException extends Exception
{
    public function __construct($email, $reason)
    {
        $this->message = "The email address {$email} failed verification check.";
        if ($reason) {
            $this->message .= "({$reason})";
        }
    }

    public function getStatusCode()
    {
        return Response::HTTP_IM_A_TEAPOT;
    }
}
