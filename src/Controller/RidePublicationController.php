<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\City;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use App\Form\RideSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RidePublicationController extends AbstractController
{
    #[Route('/conducteur/trajets/publier', name: 'ride_publish', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_DRIVER')]
    public function publish(Request $request, EntityManagerInterface $manager): Response
    {
        $cities = $manager->getRepository(City::class)->findBy([], ['name' => 'ASC']);
        if (!$request->isMethod('POST')) {
            return $this->render('ride/publish.html.twig', ['cities' => $cities]);
        }

        if (!$this->isCsrfTokenValid('publish_ride', $request->request->getString('_csrf_token'))) {
            throw $this->createAccessDeniedException('Le formulaire a expiré.');
        }

        $driver = $this->getUser();
        \assert($driver instanceof Account);
        try {
            $capacity = $request->request->getInt('capacity');
            if ($capacity < 1 || $capacity > 9) {
                throw new \InvalidArgumentException('Indiquez entre une et neuf places.');
            }
            $vehicle = new Vehicle($driver, $request->request->getString('vehicle'), $capacity);
            $ride = new Ride($driver, $vehicle, $capacity);
            $input = $request->request->all('stops');
            $rows = [];
            foreach ($input as $row) {
                if (!is_array($row)) {
                    throw new \InvalidArgumentException('Une étape est invalide.');
                }
                if (($row['city'] ?? '') !== '' || ($row['time'] ?? '') !== '' || ($row['price'] ?? '') !== '') {
                    $rows[] = $row;
                }
            }
            $times = array_map(static fn (array $row): string => is_string($row['time'] ?? null) ? $row['time'] : '', $rows);
            $schedule = RideSchedule::parse($times, new \DateTimeImmutable());
            $stops = [];
            foreach ($rows as $position => $row) {
                $cityId = filter_var($row['city'] ?? null, FILTER_VALIDATE_INT);
                $city = $cityId ? $manager->find(City::class, $cityId) : null;
                $last = $position === count($rows) - 1;
                $price = $last ? 0 : filter_var($row['price'] ?? null, FILTER_VALIDATE_INT);
                if (!$city || $price === false || ($position > 0 && $stops[$position - 1]->getCity() === $city)) {
                    throw new \InvalidArgumentException('Vérifiez les villes et les tarifs en centimes.');
                }
                $stops[] = new RideStop($ride, $city, $position, $schedule[$position], $price);
            }
        } catch (\InvalidArgumentException $error) {
            return $this->render('ride/publish.html.twig', [
                'cities' => $cities,
                'error' => $error->getMessage(),
            ], new Response(status: 422));
        }

        $manager->persist($vehicle);
        $manager->persist($ride);
        foreach ($stops as $stop) {
            $manager->persist($stop);
        }
        $manager->flush();

        $this->addFlash('info', 'Le trajet a été publié.');

        return $this->redirectToRoute('ride_publish', status: 303);
    }
}
