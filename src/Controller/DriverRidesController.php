<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Repository\DriverRideList;
use App\Service\DriverCancellation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

    #[Route('/conducteur/trajets/{id}/annuler', name: 'driver_ride_cancel', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function cancel(int $id, Request $request, DriverCancellation $cancellations): Response
    {
        if (!$this->isCsrfTokenValid('cancel_ride_'.$id, $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }

        $driver = $this->getUser();
        \assert($driver instanceof Account);
        try {
            $cancellations->cancel($id, $driver->getId());
            $this->addFlash('info', 'Trajet annulé. Les réservations concernées ont été remboursées en simulation.');
        } catch (\DomainException $error) {
            $this->addFlash('info', $error->getMessage());
        }

        return $this->redirectToRoute('driver_rides', status: 303);
    }
}
