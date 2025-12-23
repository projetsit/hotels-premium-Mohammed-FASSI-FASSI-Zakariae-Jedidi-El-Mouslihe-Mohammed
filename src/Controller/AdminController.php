<?php
namespace App\Controller;
use App\Entity\WorkOrder;
use App\Repository\HotelRepository;
use App\Repository\RoomRepository;
use App\Repository\ReservationRepository;
use App\Repository\WorkOrderRepository;
use App\Repository\WorkTypeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/occupancy', name: 'app_admin_occupancy')]
    public function occupancy(HotelRepository $repo): Response { return $this->render('admin/occupancy.html.twig', ['hotels' => $repo->findActive()]); }
    #[Route('/occupancy/{id}', name: 'app_admin_occupancy_hotel')]
    public function occupancyHotel(int $id, HotelRepository $hotelRepo, ReservationRepository $resRepo): Response
    {
        $hotel = $hotelRepo->find($id);
        if (!$hotel) throw $this->createNotFoundException();
        return $this->render('admin/occupancy_hotel.html.twig', ['hotel' => $hotel, 'activeReservations' => $resRepo->findActiveByHotel($id)]);
    }
    #[Route('/work-orders', name: 'app_admin_work_orders')]
    public function workOrders(WorkOrderRepository $repo): Response { return $this->render('admin/work_orders.html.twig', ['workOrders' => $repo->findBy([], ['createdAt' => 'DESC'])]); }
    #[Route('/work-orders/new', name: 'app_admin_work_order_new')]
    public function newWorkOrder(Request $req, HotelRepository $hotelRepo, RoomRepository $roomRepo, WorkTypeRepository $workTypeRepo, EntityManagerInterface $em): Response
    {
        if ($req->isMethod('POST')) {
            $room = $roomRepo->find($req->request->get('room'));
            $workType = $workTypeRepo->find($req->request->get('workType'));
            if ($room && $workType) {
                $wo = new WorkOrder();
                $wo->setRoom($room)->setWorkType($workType)->setCreatedBy($this->getUser())->setTitle($req->request->get('title'))->setDescription($req->request->get('description'))->setPriority($req->request->get('priority', 'medium'))->setPlannedStartDate(new \DateTime($req->request->get('plannedStartDate')))->setPlannedEndDate(new \DateTime($req->request->get('plannedEndDate')));
                if ($req->request->get('estimatedCost')) $wo->setEstimatedCost($req->request->get('estimatedCost'));
                $em->persist($wo);
                $em->flush();
                $this->addFlash('success', 'Travaux crees');
                return $this->redirectToRoute('app_admin_work_orders');
            }
        }
        return $this->render('admin/work_order_new.html.twig', ['hotels' => $hotelRepo->findActive(), 'workTypes' => $workTypeRepo->findAll()]);
    }
    #[Route('/work-orders/{id}/status', name: 'app_admin_work_order_status', methods: ['POST'])]
    public function updateStatus(int $id, Request $req, WorkOrderRepository $repo, EntityManagerInterface $em): Response
    {
        $wo = $repo->find($id);
        if (!$wo) throw $this->createNotFoundException();
        $status = $req->request->get('status');
        $wo->setStatus($status);
        if ($status === 'in_progress' && !$wo->getActualStartDate()) $wo->setActualStartDate(new \DateTime());
        if ($status === 'completed') { $wo->setActualEndDate(new \DateTime()); if ($req->request->get('actualCost')) $wo->setActualCost($req->request->get('actualCost')); }
        $em->flush();
        $this->addFlash('success', 'Statut mis a jour');
        return $this->redirectToRoute('app_admin_work_orders');
    }
    #[Route('/rooms/{hotelId}', name: 'app_admin_rooms_by_hotel', methods: ['GET'])]
    public function roomsByHotel(int $hotelId, RoomRepository $repo): Response
    {
        return $this->json(array_map(fn($r) => ['id' => $r->getId(), 'roomNumber' => $r->getRoomNumber()], $repo->findBy(['hotel' => $hotelId])));
    }
}
