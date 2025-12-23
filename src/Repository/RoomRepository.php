<?php
namespace App\Repository;
use App\Entity\Room;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $r) { parent::__construct($r, Room::class); }
    public function findAvailable(int $hotelId, \DateTime $checkIn, \DateTime $checkOut, int $guests): array
    {
        $rooms = $this->createQueryBuilder('r')
            ->join('r.classification', 'c')
            ->where('r.hotel = :h')->andWhere('r.status = :s')->andWhere('r.isActive = true')->andWhere('c.maxOccupancy >= :g')
            ->setParameter('h', $hotelId)->setParameter('s', 'available')->setParameter('g', $guests)
            ->getQuery()->getResult();
        return array_filter($rooms, function($room) use ($checkIn, $checkOut) {
            foreach ($room->getReservations() as $res) {
                if (in_array($res->getStatus(), ['pending', 'confirmed']) && $res->getCheckInDate() < $checkOut && $res->getCheckOutDate() > $checkIn) return false;
            }
            return true;
        });
    }
}
