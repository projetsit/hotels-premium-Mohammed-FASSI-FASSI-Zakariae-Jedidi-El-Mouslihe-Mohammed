<?php
namespace App\Controller;
use App\Entity\Reservation;
use App\Repository\HotelRepository;
use App\Repository\RoomRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservations')]
class ReservationController extends AbstractController
{
    #[Route('', name: 'app_reservations')]
    public function index(ReservationRepository $repo): Response
    {
        return $this->render('reservation/index.html.twig', ['reservations' => $repo->findByUser($this->getUser()->getId())]);
    }

    #[Route('/search', name: 'app_reservation_search')]
    public function search(Request $req, HotelRepository $hotelRepo, RoomRepository $roomRepo): Response
    {
        $hotels = $hotelRepo->findActive();
        $rooms = [];
        $searchDone = false;
        $hotelId = $req->request->get('hotel') ?: $req->query->get('hotel');
        $checkIn = $req->request->get('checkIn') ?: $req->query->get('checkIn');
        $checkOut = $req->request->get('checkOut') ?: $req->query->get('checkOut');
        $guests = (int)($req->request->get('guests') ?: $req->query->get('guests', 2));
        if ($hotelId && $checkIn && $checkOut) {
            $rooms = $roomRepo->findAvailable((int)$hotelId, new \DateTime($checkIn), new \DateTime($checkOut), $guests);
            $searchDone = true;
        }
        return $this->render('reservation/search.html.twig', ['hotels' => $hotels, 'rooms' => $rooms, 'searchDone' => $searchDone, 'params' => ['hotel' => $hotelId, 'checkIn' => $checkIn, 'checkOut' => $checkOut, 'guests' => $guests]]);
    }

    #[Route('/book/{roomId}', name: 'app_reservation_book', methods: ['POST'])]
    public function book(int $roomId, Request $req, RoomRepository $roomRepo, EntityManagerInterface $em): Response
    {
        $room = $roomRepo->find($roomId);
        if (!$room) { 
            $this->addFlash('error', 'Chambre non trouvee'); 
            return $this->redirectToRoute('app_reservation_search'); 
        }
        $checkIn = new \DateTime($req->request->get('checkIn'));
        $checkOut = new \DateTime($req->request->get('checkOut'));
        $nights = $checkIn->diff($checkOut)->days ?: 1;
        
        $res = new Reservation();
        $res->setUser($this->getUser())
            ->setRoom($room)
            ->setCheckInDate($checkIn)
            ->setCheckOutDate($checkOut)
            ->setNumberOfGuests((int)$req->request->get('guests', 2))
            ->setTotalPrice((string)((float)$room->getPricePerNight() * $nights))
            ->setStatus('confirmed');
        
        
        $room->setStatus('occupied');
        
        $em->persist($res);
        $em->flush();
        
        $this->addFlash('success', 'Reservation '.$res->getReservationNumber().' confirmee');
        return $this->redirectToRoute('app_reservations');
    }

    #[Route('/{id}/cancel', name: 'app_reservation_cancel', methods: ['POST'])]
    public function cancel(int $id, Request $req, ReservationRepository $repo, EntityManagerInterface $em): Response
    {
        $res = $repo->find($id);
        if (!$res || $res->getUser() !== $this->getUser() || !$res->isCancellable()) { 
            $this->addFlash('error', 'Impossible'); 
            return $this->redirectToRoute('app_reservations'); 
        }
        
        
        $res->getRoom()->setStatus('available');
        $res->cancel($req->request->get('reason'));
        
        $em->flush();
        $this->addFlash('success', 'Reservation annulee');
        return $this->redirectToRoute('app_reservations');
    }
}