<?php

namespace App\Service;

use App\Entity\Cow;
use App\Exception\BusinessException;
use App\Exception\FarmCapacityExceededException;
use App\Repository\CowRepository;
use DateTime;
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

    public function findByCode(string $code): Cow
    {
        $cow = $this->cowRepository->findOneBy(['code' => $code]);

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

        $cowDB = $this->cowRepository->findOneBy([
            'code' => $cow->getCode(),
            'slaughterDate' => null
        ]);

        if ($cowDB) {
            throw new BusinessException(
                'Já existe uma vaca viva com esse código!'
            );
        }

        $this->entityManager->persist($cow);
        $this->entityManager->flush();
    }

    public function update(Cow $cow)
    {
        // $this->validate($cow->getCode(), $cow);
        $cowDB = $this->cowRepository->findOneBy([
            'code' => $cow->getCode(),
            'slaughterDate' => null
        ]);

        if ($cowDB && $cowDB->getId() != $cow->getId()) {
            throw new BusinessException(
                'Já existe uma vaca viva com esse código!'
            );
        }

        $this->entityManager->flush();
    }

    public function delete(string $cowUuid, string $farmUuid)
    {
        $cow = $this->findByUuidAndFarm($cowUuid, $farmUuid);
        $this->entityManager->remove($cow);
        $this->entityManager->flush();
    }

    public function sendToSlaughter(string $cowUuid)
    {
        $cow = $this->findByUuid($cowUuid);
        $cow->setSlaughterDate(new DateTime());
        $this->entityManager->flush();
    }
}
