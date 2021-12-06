<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class AccountNotFoundException extends Exception
{
    private $isInternal;

    public function __construct($account_id = '<null>', $is_internal = false)
    {
        $this->message = "The Account with the ID {$account_id} cannot be found.";
        $this->isInternal = $is_internal;;
    }

    public function getStatusCode()
    {
        return $this->isInternal ? Response::HTTP_INTERNAL_SERVER_ERROR : Response::HTTP_NOT_FOUND;
    }
}
