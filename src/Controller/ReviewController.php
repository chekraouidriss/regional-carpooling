<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\Review;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReviewController extends AbstractController
{
    #[Route('/reservations/{id}/avis', name: 'booking_review', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_PASSENGER')]
    public function submit(int $id, Request $request, EntityManagerInterface $manager): Response
    {
        if (!$this->isCsrfTokenValid('review_'.$id, $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }

        $account = $this->getUser();
        \assert($account instanceof Account);
        $booking = $manager->find(Booking::class, $id);
        $isDriver = $booking && $booking->getRide()->getDriver() === $account;
        if (!$booking || (!$isDriver && $booking->getPassenger() !== $account)) {
            throw $this->createNotFoundException('Réservation introuvable.');
        }

        try {
            $review = new Review($booking, $account, $request->request->getInt('rating'), $request->request->getString('comment'), new \DateTimeImmutable());
            $manager->persist($review);
            $manager->flush();
            $this->addFlash('info', 'Votre avis a été publié.');
        } catch (UniqueConstraintViolationException) {
            $this->addFlash('info', 'Vous avez déjà publié un avis pour cette réservation.');
        } catch (\DomainException $error) {
            $this->addFlash('info', $error->getMessage());
        }

        return $this->redirectToRoute($isDriver ? 'driver_rides' : 'my_bookings', status: 303);
    }
}
