<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class WarehouseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Warehouse::class);
    }

    public function findAllWithProductCount(): array
    {
        return $this->createQueryBuilder('w')
            ->select('w.name, w.address, COUNT(p.id) AS productCount')
            ->leftJoin('w.products', 'p')
            ->groupBy('w.id')
            ->addGroupBy('w.name')
            ->addGroupBy('w.address')
            ->orderBy('w.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
