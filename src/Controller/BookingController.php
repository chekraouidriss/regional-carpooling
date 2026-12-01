<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Service\BookingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class BookingController extends AbstractController
{
    #[Route('/trajets/{rideId}/reserver', name: 'ride_book', requirements: ['rideId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_PASSENGER')]
    public function book(int $rideId, Request $request, BookingService $bookings): Response
    {
        if (!$this->isCsrfTokenValid('reserve_'.$rideId, $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }

        $passenger = $this->getUser();
        \assert($passenger instanceof Account);

        try {
            $bookings->reserve(
                $rideId,
                $passenger->getId(),
                $request->request->getInt('departure'),
                $request->request->getInt('arrival'),
                $request->request->getInt('quantity'),
            );
            $this->addFlash('info', 'Réservation confirmée. Le paiement a été simulé.');
        } catch (\DomainException $error) {
            $this->addFlash('info', $error->getMessage());
        }

        return $this->redirectToRoute('ride_search', [
            'from' => $request->request->getInt('from'),
            'to' => $request->request->getInt('to'),
            'date' => $request->request->getString('date'),
        ], Response::HTTP_SEE_OTHER);
    }
}
