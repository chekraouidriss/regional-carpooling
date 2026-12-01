<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\City;
use App\Service\RoadRouting;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RoutingPreviewController extends AbstractController
{
    #[Route('/conducteur/itineraire', name: 'ride_preview', methods: ['POST'])]
    #[IsGranted('ROLE_DRIVER')]
    public function preview(Request $request, EntityManagerInterface $manager, RoadRouting $routing): JsonResponse
    {
        if (!$this->isCsrfTokenValid('publish_ride', $request->request->getString('_csrf_token'))) {
            return $this->json(['error' => 'Le formulaire a expiré.'], 403);
        }

        $ids = $request->request->all('cities');
        if (count($ids) < 2 || count($ids) > 5) {
            return $this->json(['error' => 'Sélectionnez entre deux et cinq villes.'], 422);
        }

        $names = [];
        foreach ($ids as $id) {
            $cityId = filter_var($id, FILTER_VALIDATE_INT);
            $city = $cityId ? $manager->find(City::class, $cityId) : null;
            if (!$city) {
                return $this->json(['error' => 'Une des villes est introuvable.'], 422);
            }
            $names[] = $city->getName();
        }

        try {
            return $this->json($routing->route($names));
        } catch (\DomainException $error) {
            return $this->json(['error' => $error->getMessage()], 503);
        }
    }
}
