<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Booking;
use App\Service\PassengerCancellation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_PASSENGER')]
final class PassengerBookingsController extends AbstractController
{
    #[Route('/mes-reservations', name: 'my_bookings', methods: ['GET'])]
    public function index(EntityManagerInterface $manager): Response
    {
        return $this->render('account/bookings.html.twig', [
            'bookings' => $manager->getRepository(Booking::class)->findBy(['passenger' => $this->getUser()], ['id' => 'DESC'], 100),
        ]);
    }

    #[Route('/mes-reservations/{id}/annuler', name: 'booking_cancel', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function cancel(int $id, Request $request, PassengerCancellation $cancellations): Response
    {
        if (!$this->isCsrfTokenValid('cancel_booking_'.$id, $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }
        $user = $this->getUser();
        \assert($user instanceof Account);
        try {
            $cancellations->cancel($id, $user->getId());
            $this->addFlash('info', 'Réservation annulée. Le remboursement a été simulé.');
        } catch (\DomainException $error) {
            $this->addFlash('info', $error->getMessage());
        }

        return $this->redirectToRoute('my_bookings', status: 303);
    }
}
