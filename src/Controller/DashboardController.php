<?php
namespace App\Controller;
use App\Repository\HotelRepository;
use App\Repository\WorkOrderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response { return $this->redirectToRoute('app_dashboard'); }
    #[Route('/dashboard', name: 'app_dashboard')]
    public function dashboard(HotelRepository $hotelRepo, WorkOrderRepository $workOrderRepo): Response
    {
        return $this->render('dashboard/index.html.twig', ['hotels' => $hotelRepo->findActive(), 'delayedCount' => count($workOrderRepo->findDelayed())]);
    }
}
