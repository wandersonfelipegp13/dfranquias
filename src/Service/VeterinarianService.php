<?php

namespace App\Service;

use App\Entity\Veterinarian;
use App\Exception\EntityInUseException;
use App\Repository\VeterinarianRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VeterinarianService
{

    public function __construct(
        private VeterinarianRepository $veterinarianRepository,
        private EntityManagerInterface $entityManager
    ) {}

    public function findByUuid(string $uuid): Veterinarian
    {
        return $this->findOneOrFail(['uuid' => $uuid], 'UUID');
    }

    public function findByCrmv(string $crmv): Veterinarian
    {
        return $this->findOneOrFail(['crmv' => $crmv], 'CRMV');
    }

    private function findOneOrFail(array $criteria): Veterinarian
    {
        $vet = $this->veterinarianRepository->findOneBy($criteria);

        if (!$vet) {
            throw new NotFoundHttpException("Veterinário não encontrado!");
        }

        return $vet;
    }

    public function delete(string $uuid)
    {
        $vet = $this->findByUuid($uuid);

        if (!$vet->getFarms()->isEmpty()) {
            throw new EntityInUseException(sprintf(
                'O veterinário %s está vinculado a %d fazenda(s) e não pode '
                    . 'ser excluído.',
                $vet->getName(),
                $vet->getFarms()->count()
            ));
        }

        $this->entityManager->remove($vet);
        $this->entityManager->flush();
    }
}
