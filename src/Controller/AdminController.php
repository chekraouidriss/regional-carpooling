<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\City;
use App\Entity\Ride;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/administration', name: 'admin_index', methods: ['GET'])]
    public function index(EntityManagerInterface $manager): Response
    {
        return $this->render('admin/index.html.twig', [
            'cities' => $manager->getRepository(City::class)->findBy([], ['name' => 'ASC'], 100),
            'accounts' => $manager->getRepository(Account::class)->findBy([], ['id' => 'DESC'], 50),
            'rides' => $manager->getRepository(Ride::class)->findBy([], ['id' => 'DESC'], 50),
            'vehicles' => $manager->getRepository(Vehicle::class)->findBy([], ['id' => 'DESC'], 50),
            'bookings' => $manager->getRepository(Booking::class)->findBy([], ['id' => 'DESC'], 50),
        ]);
    }
}
