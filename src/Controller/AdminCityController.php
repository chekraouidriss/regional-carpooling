<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\City;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminCityController extends AbstractController
{
    #[Route('/administration/villes', name: 'admin_city_add', methods: ['POST'])]
    public function add(Request $request, EntityManagerInterface $manager): Response
    {
        if (!$this->isCsrfTokenValid('city_add', $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }

        try {
            $manager->persist(new City($request->request->getString('name')));
            $manager->flush();
            $this->addFlash('info', 'Ville ajoutée au catalogue.');
        } catch (UniqueConstraintViolationException) {
            $this->addFlash('info', 'Cette ville figure déjà au catalogue.');
        } catch (\InvalidArgumentException $error) {
            $this->addFlash('info', $error->getMessage());
        }

        return $this->redirectToRoute('admin_index', status: 303);
    }
}
