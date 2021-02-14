<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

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
    public function report(Exception $exception)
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
    public function render($request, Exception $exception)
    {
      // https://stackoverflow.com/questions/51065170/laravel-api-how-to-properly-handle-errors
      if ($request->wantsJson()) {   //add Accept: application/json in request
        return $this->handleApiException($request, $exception);
      } else {
        $retval = parent::render($request, $exception);
      }

      return $retval;
    }

    private function handleApiException($request, Exception $exception)
    {
        $exception = $this->prepareException($exception);

        if ($exception instanceof \Illuminate\Http\Exception\HttpResponseException) {
            $exception = $exception->getResponse();
        }

        if ($exception instanceof \Illuminate\Auth\AuthenticationException) {
            $exception = $this->unauthenticated($request, $exception);
        }

        if ($exception instanceof \Illuminate\Validation\ValidationException) {
            $exception = $this->convertValidationExceptionToResponse($exception, $request);
        }

        return $this->customApiResponse($exception);
    }

    private function customApiResponse($exception)
    {
        if (method_exists($exception, 'getStatusCode')) {
            $status_code = $exception->getStatusCode();
        } else {
            $status_code = 500;
        }
        $response = [];

        switch ($status_code) {
            case 401:
                // $response['message'] = $exception->getMessage();
                // break;
            case 403:
                // $response['message'] = $exception->getMessage();
                // break;
            case 404:
                // $response['message'] = $exception->getMessage();
                // break;
            case 405:
                $response['message'] = $exception->getMessage();
                break;
            case 422:
                $response['message'] = $exception->original['message'];
                $response['errors'] = $exception->original['errors'];
                break;
            default:
                if (method_exists($exception, 'getMessage')) {
                  $response['message'] = $exception->getMessage();
                } else {
                  $response['message'] = 'Whoops, looks like something went wrong';
                }
                break;
        }

        if (config('app.debug')) {
            if (method_exists($exception, 'getTrace')) $response['trace'] = $exception->getTrace();
            if (method_exists($exception, 'getCode')) $response['code'] = $exception->getCode();
        }

        $response['status'] = $status_code;
        return response()->json($response, $status_code);
    }
}
