<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Laravel\Passport\Exceptions\OAuthServerException;

use Exception;
use Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
        // https://stackoverflow.com/questions/51065170/laravel-api-how-to-properly-handle-errors //add Accept: application/json in request
        if ($request->wantsJson())
            return $this->handleApiException($request, $exception);
        return parent::render($request, $exception);
    }

    private function handleApiException($request, Throwable $exception)
    {
        Log::debug("Exception of " . get_class($exception) . " thrown");
        if ($exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
            return $this->modelNotFoundException($exception);
        } else if ($exception instanceof \Illuminate\Http\Exception\HttpResponseException) {
            return $exception->getResponse();
        } else if ($exception instanceof \Illuminate\Auth\AuthenticationException) {
            return $this->unauthenticated($request, $exception);
        } else if ($exception instanceof \Illuminate\Validation\ValidationException) {
            return $this->convertValidationExceptionToResponse($exception, $request);
        } else if ($exception instanceof OAuthServerException) {
            return $this->customOauthServerException($exception);
        } else if ($exception instanceof \Illuminate\Session\TokenMismatchException) {
            // A web form or cookie request failed the CSRF check (BAL-48). Answer 419 as JSON, not a 500.
            return response()->json(['message' => 'CSRF token mismatch.', 'status' => 419], 419);
        } else if ($exception instanceof \Laravel\Passport\Exceptions\MissingScopeException) {
            // The token is valid but lacks a scope the route needs (BAL-33).
            return response()->json(['message' => 'This token is not allowed to use this resource.', 'status' => 403], 403);
        } else {
            Log::debug($exception);
            return $this->customApiResponse($exception);
        }
    }

    private function customOauthServerException(OAuthServerException $exception)
    {
        $error_code = $exception->getCode();
        $status = null;
        $message = null;
        $json = [
            'message' => null,
            'status' => $status,
            'error' => null
        ];
        switch ($error_code) {
            case 6:
                $status = Response::HTTP_UNAUTHORIZED;
                $message = $exception->getMessage();
                $json = [
                        'message' => "The username/password provided did not match any active user.",
                        'status' => $status,
                        'error' => $message
                    ];
                break;
            case 3:
                $status = Response::HTTP_EXPECTATION_FAILED;
                $message = "{$exception->getMessage()} ({$exception->getCode()})";
                $json = [
                        'message' => 'Something is missing.',
                        'status' => $status,
                    ];
                break;
            default:
                $status = Response::HTTP_BAD_REQUEST;
                $message = "What did you do?!";
                $json = [
                        "message" => "No, seriously. What did you do?!?",
                        "status" => $status
                    ];
                break;
        }
        return response()->json($json)->setStatusCode($status, $message);
    }

    private function modelNotFoundException($exception)
    {
        $model = preg_replace("/(App\\\\)(Models\\\\)/", "", $exception->getModel());
        return response()->json(
            [
                'message' => "{$model} not found.",
                'status' => 404,
                'error' => $exception->getMessage()
            ]
        )->setStatusCode(
                Response::HTTP_NOT_FOUND,
                "{$exception->getMessage()}"
            );
    }

    private function customApiResponse($exception)
    {
        if (method_exists($exception, 'getStatusCode')) {
            $status_code = $exception->getStatusCode();
        } else {
            $status_code = Response::HTTP_INTERNAL_SERVER_ERROR;
        }
        $response = [];

        switch ($status_code) {
            case Response::HTTP_UNAUTHORIZED:
            case Response::HTTP_FORBIDDEN:
            case Response::HTTP_NOT_FOUND:
            case Response::HTTP_METHOD_NOT_ALLOWED:
                $response['message'] = $exception->getMessage();
                break;
            case Response::HTTP_UNPROCESSABLE_ENTITY:
                $response['message'] = $exception->original['message'];
                $response['errors'] = $exception->original['errors'];
                break;
            default:
                // if (method_exists($exception, 'getMessage')) {
                //   $response['message'] = $exception->getMessage();
                // } else {
                $response['message'] = 'Whoops, looks like something terribly went wrong.';
                $response['error'] = $exception->getMessage();
                $response['status'] = $status_code;
                // }
                break;
        }

        if (config('app.debug')) {
            if (method_exists($exception, 'getTrace'))
                $response['trace'] = $exception->getTrace();
        }
        if (method_exists($exception, 'getCode'))
            $response['code'] = $exception->getCode();

        $response['status'] = $status_code;
        return response()->json($response, $status_code);
    }
}
