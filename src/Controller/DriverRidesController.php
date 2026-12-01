<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Repository\DriverRideList;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_DRIVER')]
final class DriverRidesController extends AbstractController
{
    #[Route('/conducteur/trajets', name: 'driver_rides', methods: ['GET'])]
    public function index(DriverRideList $rides): Response
    {
        $driver = $this->getUser();
        \assert($driver instanceof Account);

        return $this->render('ride/driver.html.twig', ['rides' => $rides->forDriver($driver)]);
    }
}
