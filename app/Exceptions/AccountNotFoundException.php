<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class AccountNotFoundException extends Exception implements HttpExceptionInterface
{
    private $isInternal;

    public function __construct($account_id = '<null>', $is_internal = false)
    {
        $this->message = "The Account with the ID {$account_id} cannot be found.";
        $this->isInternal = $is_internal;
    }

    public function getStatusCode(): int
    {
        return $this->isInternal ? Response::HTTP_I_AM_A_TEAPOT : Response::HTTP_NOT_FOUND;
    }

    public function getHeaders(): array
    {
        return [];
    }

}
