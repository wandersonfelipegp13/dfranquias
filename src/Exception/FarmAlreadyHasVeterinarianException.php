<?php

namespace App\Exception;

class FarmAlreadyHasVeterinarianException extends BusinessException
{
    public function __construct()
    {
        parent::__construct('Esta fazenda já possui este veterinário vinculado.');
    }
}
