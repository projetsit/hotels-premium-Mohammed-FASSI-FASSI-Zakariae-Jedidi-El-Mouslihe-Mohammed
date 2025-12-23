<?php
namespace App\DataFixtures;
use App\Entity\User;
use App\Entity\Hotel;
use App\Entity\Service;
use App\Entity\RoomClassification;
use App\Entity\Room;
use App\Entity\WorkType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;
    
    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }
    
    public function load(ObjectManager $m): void
    {
        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('System');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $m->persist($admin);
        
        $client = new User();
        $client->setEmail('client1@test.com');
        $client->setFirstName('Client');
        $client->setLastName('User');
        $client->setRoles(['ROLE_USER']);
        $client->setPassword($this->hasher->hashPassword($client, 'client123'));
        $m->persist($client);

        $classifications = [];
        $classData = [
            ['Standard', 'STD', 'Double', 2, 20, '80'],
            ['Superieure', 'SUP', 'Queen', 2, 25, '120'],
            ['Deluxe', 'DLX', 'King', 3, 35, '180'],
            ['Suite', 'STE', 'King', 4, 50, '280'],
        ];
        foreach ($classData as $c) {
            $cl = new RoomClassification();
            $cl->setName($c[0]);
            $cl->setCode($c[1]);
            $cl->setBedType($c[2]);
            $cl->setMaxOccupancy($c[3]);
            $cl->setRoomSize($c[4]);
            $cl->setBasePrice($c[5]);
            $m->persist($cl);
            $classifications[] = $cl;
        }

        $hotelsData = [
            ['Hotel 1', 'Adresse 1', 'Ville 1', 'Pays 1', '10001', '0100000001', 'hotel1@test.com'],
            ['Hotel 2', 'Adresse 2', 'Ville 2', 'Pays 1', '20002', '0200000002', 'hotel2@test.com'],
            ['Hotel 3', 'Adresse 3', 'Ville 3', 'Pays 1', '30003', '0300000003', 'hotel3@test.com'],
        ];
        foreach ($hotelsData as $h) {
            $hotel = new Hotel();
            $hotel->setName($h[0]);
            $hotel->setAddress($h[1]);
            $hotel->setCity($h[2]);
            $hotel->setCountry($h[3]);
            $hotel->setPostalCode($h[4]);
            $hotel->setPhone($h[5]);
            $hotel->setEmail($h[6]);
            $hotel->setDescription('Description ' . $h[0]);
            $hotel->setStars(rand(3, 5));
            $m->persist($hotel);

            for ($floor = 1; $floor <= 4; $floor++) {
                $service = new Service();
                $service->setHotel($hotel);
                $service->setName('Etage ' . $floor);
                $service->setType('floor');
                $service->setFloorNumber($floor);
                $m->persist($service);

                for ($r = 1; $r <= 3; $r++) {
                    $room = new Room();
                    $room->setHotel($hotel);
                    $room->setService($service);
                    $room->setClassification($classifications[array_rand($classifications)]);
                    $room->setRoomNumber($floor . '0' . $r);
                    $room->setFloor($floor);
                    $room->setStatus('available');
                    $room->setPricePerNight((string)rand(80, 200));
                    $m->persist($room);
                }
            }
        }

        $workTypesData = [
            ['Nettoyage', 'CLN', 'cleaning', 'low'],
            ['Plomberie', 'PLB', 'maintenance', 'high'],
            ['Electricite', 'ELC', 'maintenance', 'high'],
            ['Peinture', 'PNT', 'renovation', 'medium'],
        ];
        foreach ($workTypesData as $wt) {
            $workType = new WorkType();
            $workType->setName($wt[0]);
            $workType->setCode($wt[1]);
            $workType->setCategory($wt[2]);
            $workType->setDefaultPriority($wt[3]);
            $m->persist($workType);
        }

        $m->flush();
    }
}