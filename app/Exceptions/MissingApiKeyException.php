<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class MissingApiKeyException extends Exception
{

    private $missingKey;

    public function __construct($key = null) {
        $this->message = "A third-party request could not be completed due to a missing " . ($key ?? 'API') . " key.";
        $this->missingKey = $key;
    }

    public function context()
    {
        return ['missing_key' => $this->missingKey];
    }

    public function getStatusCode() {
        return Response::HTTP_NOT_IMPLEMENTED;
    }
}
