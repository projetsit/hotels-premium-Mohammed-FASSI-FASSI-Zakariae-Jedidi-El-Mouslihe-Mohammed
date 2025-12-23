<?php
namespace App\Repository;
use App\Entity\Hotel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class HotelRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $r) { parent::__construct($r, Hotel::class); }
    public function findActive(): array { return $this->findBy(['isActive' => true], ['name' => 'ASC']); }
}
