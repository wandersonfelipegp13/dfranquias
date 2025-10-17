<?php

namespace App\Repository;

use App\Entity\Cow;
use App\Entity\Farm;
use DateTime;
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

    public function listAllForSlaughter(): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c');

        $fiveYearsAgo = (new \DateTime())->modify('-5 years');

        return $qb
            ->andWhere('c.slaughterDate IS NULL')
            ->andWhere(
                $qb->expr()->orX(
                    'c.birthDate < :fiveYearsAgo',
                    'c.weeklyMilkLiters < 40',
                    '(c.weeklyMilkLiters < 70 AND c.feed / 7 > 50)',
                    'c.weight > :weightLimit'
                )
            )
            ->setParameter('fiveYearsAgo', $fiveYearsAgo)
            ->setParameter('weightLimit', 18 * 15);

        return $qb;
    }

    public function listAllSlaughtered(
        ?Farm $farm,
        ?DateTime $start,
        ?DateTime $end
    ): QueryBuilder {

        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.slaughterDate IS NOT NULL');

        if ($farm) {
            $qb->andWhere('c.farm = :farm')
                ->setParameter('farm', $farm);
        }

        if ($start) {
            $qb->andWhere('c.slaughterDate >= :start')
                ->setParameter('start', $start->setTime(0, 0, 0));
        }

        if ($end) {
            $qb->andWhere('c.slaughterDate <= :end')
                ->setParameter('end', $end->setTime(23, 59, 59));
        }

        $qb->orderBy('c.slaughterDate', 'DESC');

        return $qb;
    }

    public function getTotalWeeklyMilk(): float
    {
        return (float) $this->createQueryBuilder('c')
            ->select('COALESCE(SUM(c.weeklyMilkLiters), 0)')
            ->andWhere('c.slaughterDate IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getTotalWeeklyFeed(): float
    {
        return (float) $this->createQueryBuilder('c')
            ->select('COALESCE(SUM(c.feed), 0)')
            ->andWhere('c.slaughterDate IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countYoungerThanOneYearAndHighFeed(): int
    {
        $oneYearAgo = (new \DateTime())->modify('-1 year');

        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.birthDate > :limit')
            ->andWhere('c.feed > 500')
            ->setParameter('limit', $oneYearAgo)
            ->andWhere('c.slaughterDate IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
