<?php

namespace App\Exception;

use RuntimeException;

class BusinessException extends RuntimeException
{

    public function __construct(?string $message = null)
    {
        parent::__construct($message ?? 'Erro de negócio.');
    }
}
