<?php
namespace src\exceptions;

use Exception;

class DuplicateEntryException extends Exception
{
    public function __construct($message = "Entrada duplicada", $code = 0, Exception $previous = null) {
        parent::__construct($message, $code, $previous);
    }
}