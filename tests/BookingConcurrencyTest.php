<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\BookingService;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use PHPUnit\Framework\TestCase;

final class BookingConcurrencyTest extends TestCase
{
    private Connection $db;
    private array $accounts = [];
    private array $cities = [];
    private ?int $vehicle = null;
    private ?int $ride = null;

    protected function setUp(): void
    {
        if (getenv('CARPOOL_MYSQL_TEST') !== '1') {
            self::markTestSkipped('Le test de concurrence nécessite MySQL.');
        }

        $this->db = DriverManager::getConnection([
            'driver' => 'pdo_mysql',
            'host' => getenv('CARPOOL_MYSQL_HOST') ?: 'mysql',
            'dbname' => getenv('CARPOOL_MYSQL_DATABASE') ?: 'carpool',
            'user' => 'carpool',
            'password' => getenv('DB_PASSWORD'),
        ]);
    }

    public function testDeuxPassagersNePeuventPasReserverLaMemeDernierePlace(): void
    {
        $suffix = bin2hex(random_bytes(6));
        foreach (['conducteur', 'un', 'deux', 'trois'] as $name) {
            $this->db->insert('account', [
                'email' => $name.'-'.$suffix.'@example.test',
                'display_name' => $name,
                'password' => 'compte-de-test-inactif',
                'roles' => '[]',
            ]);
            $this->accounts[] = (int) $this->db->lastInsertId();
        }
        foreach (['Départ', 'Étape', 'Arrivée'] as $name) {
            $this->db->insert('city', ['name' => $name.' '.$suffix]);
            $this->cities[] = (int) $this->db->lastInsertId();
        }
        $this->db->insert('vehicle', ['owner_id' => $this->accounts[0], 'label' => 'Test', 'capacity' => 1]);
        $this->vehicle = (int) $this->db->lastInsertId();
        $this->db->insert('ride', [
            'driver_id' => $this->accounts[0], 'vehicle_id' => $this->vehicle, 'capacity' => 1, 'cancelled' => 0,
        ]);
        $this->ride = (int) $this->db->lastInsertId();
        $stops = [];
        foreach ($this->cities as $index => $city) {
            $this->db->insert('ride_stop', [
                'ride_id' => $this->ride, 'city_id' => $city, 'position' => $index,
                'passing_at' => gmdate('Y-m-d H:i:s', time() + 86400 + 3600 * $index),
                'price_to_next' => $index < 2 ? 1000 : 0,
            ]);
            $stops[] = (int) $this->db->lastInsertId();
        }

        $workers = [];
        $this->db->beginTransaction();
        try {
            $this->db->fetchOne('SELECT id FROM ride WHERE id = ? FOR UPDATE', [$this->ride]);
            foreach ([$this->accounts[1], $this->accounts[2]] as $passenger) {
                $process = proc_open(
                    [PHP_BINARY, __DIR__.'/Support/reserve.php', $this->ride, $passenger, $stops[0], $stops[1], 1],
                    [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                    $pipes,
                );
                self::assertIsResource($process);
                $workers[] = [$process, $pipes];
                self::assertSame("prêt\n", fgets($pipes[1]));
            }
        } finally {
            $this->db->commit();
        }

        $outcomes = [];
        foreach ($workers as [$process, $pipes]) {
            $outcomes[] = trim(stream_get_contents($pipes[1]));
            $errors = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            self::assertSame(0, proc_close($process), $errors);
        }
        self::assertEqualsCanonicalizing(['confirmée', 'La portion ne dispose plus d’assez de places.'], $outcomes);

        $booking = (new BookingService($this->db))->reserve($this->ride, $this->accounts[3], $stops[1], $stops[2], 1);
        self::assertGreaterThan(0, $booking);
        self::assertSame(2, (int) $this->db->fetchOne('SELECT COUNT(*) FROM booking WHERE ride_id = ?', [$this->ride]));
    }

    protected function tearDown(): void
    {
        if ($this->ride !== null) {
            $this->db->delete('booking', ['ride_id' => $this->ride]);
            $this->db->delete('ride_stop', ['ride_id' => $this->ride]);
            $this->db->delete('ride', ['id' => $this->ride]);
        }
        if ($this->vehicle !== null) {
            $this->db->delete('vehicle', ['id' => $this->vehicle]);
        }
        foreach ($this->cities as $id) {
            $this->db->delete('city', ['id' => $id]);
        }
        foreach ($this->accounts as $id) {
            $this->db->delete('account', ['id' => $id]);
        }
    }
}
