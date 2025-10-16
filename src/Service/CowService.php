<?php

namespace App\Service;

use App\Entity\Cow;
use App\Exception\BusinessException;
use App\Exception\FarmCapacityExceededException;
use App\Repository\CowRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CowService
{

    public function __construct(
        private CowRepository $cowRepository,
        private EntityManagerInterface $entityManager,
        private FarmService $farmService
    ) {}

    public function findByUuid(string $uuid): Cow
    {
        $cow = $this->cowRepository->findOneBy(['uuid' => $uuid]);

        if (!$cow) {
            throw new NotFoundHttpException('Vaca não encontrada!');
        }

        return $cow;
    }

    public function findByUuidAndFarm(string $cowUuid, string $farmUuid): Cow
    {
        $farm = $this->farmService->findByUuid($farmUuid);
        $cow = $this->findByUuid($cowUuid);

        if (!$farm->getCows()->contains($cow)) {
            throw new NotFoundHttpException(
                'Vaca não encontrada!'
            );
        }

        return $cow;
    }

    public function save(Cow $cow, string $farmUuid)
    {
        $farm = $this->farmService->findByUuid($farmUuid);

        if (
            $farm->getSize() * 18 <
            $this->cowRepository->countAliveByFarm($farm)
        ) {
            throw new FarmCapacityExceededException($farm);
        }

            $cow->setFarm($farm);

        $this->validate($cow->getCode());

        $this->entityManager->persist($cow);
        $this->entityManager->flush();
    }

    public function update(Cow $cow)
    {
        $this->validate($cow->getCode());
        $this->entityManager->flush();
    }

    private function validate(string $code)
    {
        if ($this->cowRepository->existsLivingCowWithCode($code)) {
            throw new BusinessException(
                'Já existe uma vaca viva com esse código!'
            );
        }
    }

    public function delete(string $cowUuid, string $farmUuid)
    {
        $cow = $this->findByUuidAndFarm($cowUuid, $farmUuid);
        $this->entityManager->remove($cow);
        $this->entityManager->flush();
    }
}
