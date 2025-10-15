<?php

namespace App\Exception;

class EntityInUseException extends BusinessException
{

    public function __construct(?string $message = null)
    {
        parent::__construct($message ?? 'Entidate em uso.');
    }
}
