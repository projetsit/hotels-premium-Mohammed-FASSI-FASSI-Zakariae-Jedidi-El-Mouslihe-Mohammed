<?php
namespace App\Repository;
use App\Entity\WorkOrder;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class WorkOrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $r) { parent::__construct($r, WorkOrder::class); }
    public function findDelayed(): array { return $this->createQueryBuilder('w')->where('w.status != :c')->andWhere('w.plannedEndDate < :n')->setParameter('c', 'completed')->setParameter('n', new \DateTime())->getQuery()->getResult(); }
}
