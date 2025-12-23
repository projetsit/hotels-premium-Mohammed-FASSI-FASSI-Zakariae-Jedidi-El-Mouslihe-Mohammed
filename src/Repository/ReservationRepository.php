<?php
namespace App\Repository;
use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $r) { parent::__construct($r, Reservation::class); }
    public function findByUser(int $userId): array { return $this->createQueryBuilder('r')->where('r.user = :u')->orderBy('r.createdAt', 'DESC')->setParameter('u', $userId)->getQuery()->getResult(); }
    public function findActiveByHotel(int $hotelId): array { return $this->createQueryBuilder('r')->join('r.room', 'room')->where('room.hotel = :h')->andWhere('r.status IN (:s)')->setParameter('h', $hotelId)->setParameter('s', ['pending', 'confirmed'])->getQuery()->getResult(); }
}
