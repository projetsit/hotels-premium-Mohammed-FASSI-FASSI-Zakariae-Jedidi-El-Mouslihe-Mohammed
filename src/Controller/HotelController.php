<?php
namespace App\Controller;
use App\Repository\HotelRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/hotels')]
class HotelController extends AbstractController
{
    #[Route('', name: 'app_hotels')]
    public function index(HotelRepository $repo): Response { return $this->render('hotel/index.html.twig', ['hotels' => $repo->findActive()]); }
    #[Route('/{id}', name: 'app_hotel_show')]
    public function show(int $id, HotelRepository $repo): Response
    {
        $hotel = $repo->find($id);
        if (!$hotel) throw $this->createNotFoundException();
        return $this->render('hotel/show.html.twig', ['hotel' => $hotel]);
    }
}
