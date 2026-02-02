<?php

namespace App\Repository;

use App\Entity\PizzaSize;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PizzaSize>
 *
 * @method PizzaSize|null find($id, $lockMode = null, $lockVersion = null)
 * @method PizzaSize|null findOneBy(array $criteria, array $orderBy = null)
 * @method PizzaSize[]    findAll()
 * @method PizzaSize[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PizzaSizeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PizzaSize::class);
    }

    public function save(PizzaSize $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(PizzaSize $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
} 