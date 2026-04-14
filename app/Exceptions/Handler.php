<?php

namespace App\Exceptions;

use App\Exceptions\NotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (Throwable $exception, $request) {
            if ($request->is('api/*')) {
                return $this->handleApiException($exception);
            } else if ($request->ajax()) {
                // Handle the AJAX request
                return $this->handleAjaxException($exception);
            }
        });
    }

    protected function handleApiException(Throwable $e)
    {
        \Log::error('API Exception:', [
            'exception' => $e,
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
        ]);

        if ($e instanceof ValidationException) {
            $error = array_values($e->errors())[0][0];
            return response()->json([
                'error' => 'Validation failed',
                'status' => false,
                'status_code' => 400,
                'message' => $error,
                'data' => null,
            ], 200);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'error' => 'Unauthenticated',
                'status' => false,
                'status_code' => 401,
                'message' => 'You need to log in to access this resource',
                'data' => null,
            ], 401);
        }

        if ($e instanceof HttpException) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => $e->getStatusCode(),
                'message' => 'An error occurred with the request',
                'data' => null,
            ], $e->getStatusCode());
        }

        // Query exception (Database error) handling
        if ($e instanceof QueryException) {
            return response()->json([
                'error' => 'Database error occurred',
                'status' => false,
                'status_code' => 500,
                'message' => 'There was an issue with the database query',
                'data' => null,
            ], 500);
        }
        if ($e instanceof NotFoundException) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 404,
                'message' => $e->getMessage(),
                'data' => null,
            ], 404);
        }
        // Generic 401 and 404 exceptions (custom exceptions)
        if ($e instanceof \Exception && $e->getCode() === 401) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 401,
                'message' => 'Unauthorized access',
                'data' => null,
            ], 200);
        }
        if ($e instanceof \Exception && $e->getCode() === 404) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 404,
                'message' => 'Resource not found',
                'data' => null,
            ], 404);
        }

        // $message =  'Internal Server Error';
        // if($e->getMessage() == "Unauthenticated."){
        //     $message = 'You need to log in to access this resource';

        // }

        // Default generic server error
        return response()->json([
            'error' => $e->getMessage(),
            'status' => false,
            'status_code' => 500,
            'message' => $e->getMessage(),
            'data' => null,
        ], 200);
    }

    protected function handleAjaxException(Throwable $e)
    {
        \Log::error('API Exception:', [
            'exception' => $e,
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
        ]);

        if ($e instanceof ValidationException) {
            $error = array_values($e->errors())[0][0];
            return response()->json([
                'message' => $error,
                'msg' => $error,
                'error_details' => $e->errors(),
                'status' => false,
                'status_code' => 400,
                'error' => 'Validation failed',
                'data' => null,
            ], 200);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'error' => 'Unauthenticated',
                'status' => false,
                'status_code' => 401,
                'message' => 'You need to log in to access this resource',
                'msg' => 'You need to log in to access this resource',
                'data' => null,
            ], 200);
        }

        if ($e instanceof HttpException) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => $e->getStatusCode(),
                'message' => 'An error occurred with the request',
                'data' => null,
            ], $e->getStatusCode());
        }

        // Query exception (Database error) handling
        if ($e instanceof QueryException) {
            return response()->json([
                'error' => 'Database error occurred',
                'status' => false,
                'status_code' => 500,
                'message' => 'There was an issue with the database query',
                'data' => null,
            ], 200);
        }
        if ($e instanceof NotFoundException) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 404,
                'message' => $e->getMessage(),
                'data' => null,
            ], 200);
        }
        // Generic 401 and 404 exceptions (custom exceptions)
        if ($e instanceof \Exception && $e->getCode() === 401) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 401,
                'message' => 'Unauthorized access',
                'data' => null,
            ], 200);
        }
        if ($e instanceof \Exception && $e->getCode() === 404) {
            return response()->json([
                'error' => $e->getMessage(),
                'status' => false,
                'status_code' => 404,
                'message' => 'Resource not found',
                'data' => null,
            ], 200);
        }

        // Default generic server error
        return response()->json([
            'error' => 'Something went wrong',
            'status' => false,
            'status_code' => 500,
            'message' => 'Internal Server Error',

            'data' => ['error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()]
        ], 200);
    }
}
