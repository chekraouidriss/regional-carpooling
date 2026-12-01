<?php

declare(strict_types=1);

use App\Service\BookingService;
use Doctrine\DBAL\DriverManager;

require dirname(__DIR__, 2).'/vendor/autoload.php';

$db = DriverManager::getConnection([
    'driver' => 'pdo_mysql',
    'host' => getenv('CARPOOL_MYSQL_HOST') ?: 'mysql',
    'dbname' => getenv('CARPOOL_MYSQL_DATABASE') ?: 'carpool',
    'user' => 'carpool',
    'password' => getenv('DB_PASSWORD'),
]);
fwrite(STDOUT, "prêt\n");
fflush(STDOUT);

try {
    (new BookingService($db))->reserve(...array_map('intval', array_slice($argv, 1)));
    fwrite(STDOUT, "confirmée\n");
} catch (DomainException $error) {
    fwrite(STDOUT, $error->getMessage()."\n");
}
