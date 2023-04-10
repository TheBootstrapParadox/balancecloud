<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class BadEmailAddressException extends Exception implements HttpExceptionInterface
{
    public function __construct($email, $reason)
    {
        $this->message = "The email address {$email} failed verification check.";
        if ($reason) {
            $this->message .= "({$reason})";
        }
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_I_AM_A_TEAPOT;
    }

    public function getHeaders(): array
    {
        return [];
    }
}
