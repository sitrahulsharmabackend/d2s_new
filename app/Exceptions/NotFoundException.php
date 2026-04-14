<?php
namespace App\Exceptions;

use Exception;

class NotFoundException extends Exception
{
    /**
     * Create a new instance of the exception.
     *
     * @param string $message
     * @param int $code
     */
    public function __construct($message = "Resource not found", $code = 404)
    {
        // Pass the message and code to the base Exception constructor
        parent::__construct($message, $code);
    }
}
