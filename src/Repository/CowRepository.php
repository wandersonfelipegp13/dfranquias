<?php

namespace App\Repository;

use App\Entity\Cow;
use App\Entity\Farm;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cow>
 */
class CowRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cow::class);
    }

    public function listAll(?Farm $farm = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c');

        if ($farm) {
            $qb
                ->innerJoin('c.farm', 'f')
                ->andWhere('f = :farm')
                ->setParameter('farm', $farm)
                ->andWhere('c.slaughterDate IS NULL');
        }

        return $qb;
    }

    public function existsLivingCowWithCode(string $code): bool
    {
        return (bool) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.code = :code')
            ->andWhere('c.slaughterDate IS NULL')
            ->setParameter('code', $code)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function countAliveByFarm(Farm $farm): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.farm = :farm')
            ->setParameter('farm', $farm)
            ->andWhere('c.slaughterDate IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
