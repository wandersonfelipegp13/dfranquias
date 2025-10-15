<?php

namespace App\Repository;

use App\Entity\Farm;
use App\Entity\Veterinarian;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Veterinarian>
 */
class VeterinarianRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Veterinarian::class);
    }

    public function listAll(?Farm $farm = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('v');

        if ($farm) {
            $qb
                ->innerJoin('v.farms', 'f')
                ->andWhere('f = :farm')
                ->setParameter('farm', $farm);
        }

        return $qb;
    }
}
