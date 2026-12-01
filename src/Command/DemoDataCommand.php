<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Account;
use App\Entity\Booking;
use App\Entity\City;
use App\Entity\Review;
use App\Entity\Ride;
use App\Entity\RideStop;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:demo', description: 'Initialise les données de démonstration.')]
final class DemoDataCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $manager,
        private readonly UserPasswordHasherInterface $hasher,
        #[Autowire('%env(DEMO_PASSWORD)%')] private readonly string $demoPassword,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if ($this->manager->getRepository(Account::class)->findOneBy(['email' => 'admin@demo.example'])) {
            $output->writeln('Les données de démonstration sont déjà présentes.');

            return Command::SUCCESS;
        }
        if (strlen($this->demoPassword) < 12 || strlen($this->demoPassword) > 72) {
            $output->writeln('<error>Définissez DEMO_PASSWORD avec 12 à 72 octets.</error>');

            return Command::INVALID;
        }

        $this->manager->wrapInTransaction(function (): void {
            $cities = $this->cities();
            $admin = $this->account('admin', 'Administration démo');
            $admin->grantAdminRole();
            $driver = $this->account('conducteur', 'Salma Amrani', true);
            $otherDriver = $this->account('conducteur2', 'Youssef Idrissi', true);
            $passenger = $this->account('passager', 'Nadia Benali');
            $otherPassenger = $this->account('passager2', 'Omar El Fassi');

            $now = new \DateTimeImmutable('today 09:00', new \DateTimeZone('Africa/Casablanca'));
            $future = $this->route($driver, 'Berline grise', 3, $now->modify('+1 day'), [
                [$cities['Agadir'], 0, 3500], [$cities['Marrakech'], 180, 4500], [$cities['Casablanca'], 390, 0],
            ]);
            $this->manager->persist(new Booking($future[0]->getRide(), $passenger, $future[0], $future[1], 1, 3500));
            $this->manager->persist(new Booking($future[0]->getRide(), $otherPassenger, $future[1], $future[2], 1, 4500));
            $this->route($otherDriver, 'Citadine blanche', 2, $now->modify('+2 days'), [
                [$cities['Essaouira'], 0, 3000], [$cities['Agadir'], 165, 0],
            ]);
            $past = $this->route($otherDriver, 'Citadine blanche', 2, $now->modify('-2 days'), [
                [$cities['Rabat'], 0, 3000], [$cities['Casablanca'], 80, 0],
            ]);
            $booking = new Booking($past[0]->getRide(), $passenger, $past[0], $past[1], 1, 3000);
            $this->manager->persist($booking);
            $this->manager->persist(new Review($booking, $passenger, 5, 'Trajet ponctuel et agréable.', $now));
        });

        $output->writeln('Données de démonstration initialisées.');

        return Command::SUCCESS;
    }

    /** @return array<string, City> */
    private function cities(): array
    {
        $cities = [];
        foreach (['Agadir', 'Marrakech', 'Casablanca', 'Rabat', 'Essaouira', 'Tanger', 'Fès'] as $name) {
            $city = $this->manager->getRepository(City::class)->findOneBy(['name' => $name]) ?? new City($name);
            $this->manager->persist($city);
            $cities[$name] = $city;
        }

        return $cities;
    }

    private function account(string $localPart, string $name, bool $driver = false): Account
    {
        $account = new Account($localPart.'@demo.example', $name, $driver);
        $account->setPasswordHash($this->hasher->hashPassword($account, $this->demoPassword));
        $this->manager->persist($account);

        return $account;
    }

    /**
     * @param list<array{City, int, int}> $entries
     * @return list<RideStop>
     */
    private function route(Account $driver, string $label, int $capacity, \DateTimeImmutable $start, array $entries): array
    {
        $vehicle = new Vehicle($driver, $label, $capacity);
        $ride = new Ride($driver, $vehicle, $capacity);
        $this->manager->persist($vehicle);
        $this->manager->persist($ride);
        $stops = [];
        foreach ($entries as $position => [$city, $minutes, $price]) {
            $stop = new RideStop($ride, $city, $position, $start->modify('+'.$minutes.' minutes'), $price);
            $this->manager->persist($stop);
            $stops[] = $stop;
        }

        return $stops;
    }
}
