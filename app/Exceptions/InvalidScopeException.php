<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;


class InvalidScopeException extends Exception implements HttpExceptionInterface
{

    public function __construct($client, $scope)
    {
        $this->message = "The requested scope is invalid, unknown, or malformed";
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_FORBIDDEN;
    }

    public function getHeaders(): array
    {
        return [];
    }
}
