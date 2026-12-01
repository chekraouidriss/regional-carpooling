<?php

declare(strict_types=1);

namespace App\Tests;

use App\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;

final class AdminAccessTest extends TestCase
{
    public function testLeVisiteurDoitSAuthentifier(): void
    {
        (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
        $kernel = new Kernel('test', true);

        try {
            $response = $kernel->handle(Request::create('/administration'));
            self::assertSame(302, $response->getStatusCode());
            self::assertStringEndsWith('/connexion', $response->headers->get('Location') ?? '');
            $response = $kernel->handle(Request::create('/administration/villes', 'POST', ['name' => 'Agadir']));
            self::assertSame(302, $response->getStatusCode());
        } finally {
            $kernel->shutdown();
        }
    }
}
