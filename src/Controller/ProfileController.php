<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Repository\ProfileReviews;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    #[Route('/profils/{id}', name: 'account_profile', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function profile(int $id, EntityManagerInterface $manager, ProfileReviews $reviews): Response
    {
        $account = $manager->find(Account::class, $id);
        if (!$account) {
            throw $this->createNotFoundException('Profil introuvable.');
        }

        return $this->render('account/profile.html.twig', [
            'name' => $account->getDisplayName(),
            ...$reviews->forAccount($id),
        ]);
    }
}
