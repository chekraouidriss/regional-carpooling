<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\City;
use App\Repository\RideSearch;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RideSearchController extends AbstractController
{
    #[Route('/', name: 'ride_search', methods: ['GET'])]
    public function search(Request $request, RideSearch $search, EntityManagerInterface $manager): Response
    {
        $cities = $manager->getRepository(City::class)->findBy([], ['name' => 'ASC']);
        $results = null;
        $error = null;
        $from = $request->query->getInt('from');
        $to = $request->query->getInt('to');
        $date = $request->query->getString('date');
        if ($request->query->has('date')) {
            try {
                if ($from < 1 || $to < 1 || $from === $to) {
                    throw new \InvalidArgumentException('Sélectionnez deux villes différentes.');
                }
                $results = $search->find($from, $to, $date);
            } catch (\InvalidArgumentException $exception) {
                $error = $exception->getMessage();
            }
        }

        return $this->render('ride/search.html.twig', compact('cities', 'results', 'error', 'from', 'to', 'date'));
    }
}
