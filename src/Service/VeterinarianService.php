<?php

namespace App\Service;

use App\Entity\Veterinarian;
use App\Repository\VeterinarianRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VeterinarianService
{

    public function __construct(
        private VeterinarianRepository $veterinarianRepository
    ) {}

    public function findByUuid(string $uuid): Veterinarian
    {
        $vet = $this->veterinarianRepository->findOneBy(['uuid' => $uuid]);

        if (!$vet) {
            throw new NotFoundHttpException('Veterinário não encontrado!');
        }

        return $vet;
    }
}
