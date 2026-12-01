<?php

declare(strict_types=1);

namespace App\Tests;

use App\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;

final class LogoutTest extends TestCase
{
    public function testLaDeconnexionExigeUneRequetePost(): void
    {
        (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
        $kernel = new Kernel('test', true);
        try {
            self::assertSame(405, $kernel->handle(Request::create('/deconnexion'))->getStatusCode());
        } finally {
            $kernel->shutdown();
        }
    }
}
