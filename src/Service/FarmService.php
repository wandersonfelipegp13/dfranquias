<?php

namespace App\Service;

use App\Entity\Farm;
use App\Exception\BusinessException;
use App\Exception\EntityInUseException;
use App\Exception\FarmAlreadyHasVeterinarianException;
use App\Exception\FarmCapacityExceededException;
use App\Repository\CowRepository;
use App\Repository\FarmRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FarmService
{

    public function __construct(
        private FarmRepository $farmRepository,
        private VeterinarianService $vetService,
        private EntityManagerInterface $entityManager,
        private CowRepository $cowRepository
    ) {}

    public function findByUuid(string $uuid): Farm
    {
        $farm = $this->farmRepository->findOneBy(['uuid' => $uuid]);

        if (!$farm) {
            throw new NotFoundHttpException('Fazenda não encontrada!');
        }

        return $farm;
    }

    public function update(Farm $farm)
    {
        $cowsCount = $this->cowRepository->countAliveByFarm($farm);

        if ($farm->getSize() * 18 < $cowsCount) {
            throw new BusinessException(
                sprintf(
                    'Não é possível diminuir o tamanho da fazenda, pois '
                        . 'esta possui %d vacas, e %d ha.',
                    $cowsCount,
                    $farm->getSize()
                )
            );
        }

        $this->entityManager->flush();
    }

    public function disassociate(string $farmUuid, string $vetUuid): void
    {
        $farm = $this->findByUuid($farmUuid);
        $vet  = $this->vetService->findByUuid($vetUuid);

        if (!$farm->getVeterinarians()->contains($vet)) {
            throw new NotFoundHttpException(
                'Veterinário não está associado(a) à fazenda!".'
            );
        }

        $farm->removeVeterinarian($vet);
        $this->entityManager->flush();
    }


    public function associate(string $farmUuid, string $crmv): void
    {
        $farm = $this->findByUuid($farmUuid);
        $vet = $this->vetService->findByCrmv($crmv);

        if ($farm->getVeterinarians()->contains($vet)) {
            throw new FarmAlreadyHasVeterinarianException();
        }

        $farm->addVeterinarian($vet);
        $this->entityManager->flush();
    }

    public function delete(string $uuid): void
    {
        try {
            $farm = $this->findByUuid($uuid);
            $this->entityManager->remove($farm);
            $this->entityManager->flush();
        } catch (ForeignKeyConstraintViolationException $ex) {
            throw new EntityInUseException('Não é possível excluir esta '
                . 'fazenda, pois ela possui vacas cadastradas.');
        }
    }
}
