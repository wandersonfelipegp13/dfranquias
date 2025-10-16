<?php

namespace App\Exception;

use App\Entity\Farm;
use App\Exception\BusinessException;

class FarmCapacityExceededException extends BusinessException
{
    public function __construct(Farm $farm)
    {
        $limit = $farm->getSize() * 18;
        $size = $farm->getSize();

        parent::__construct(
            sprintf(
                'A fazenda "%s" (%.2d ha) atingiu o limite de %d animais.',
                $farm->getName(),
                $size,
                $limit,
            )
        );
    }
}
