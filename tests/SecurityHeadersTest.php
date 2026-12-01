<?php

declare(strict_types=1);

namespace App\Tests;

use App\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;

final class SecurityHeadersTest extends TestCase
{
    public function testLesEnTetesProtegentLaPageDeConnexion(): void
    {
        (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
        $kernel = new Kernel('test', true);

        try {
            $response = $kernel->handle(Request::create('https://example.test/administration'));
            self::assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
            self::assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy') ?? '');
            self::assertSame('max-age=31536000', $response->headers->get('Strict-Transport-Security'));
        } finally {
            $kernel->shutdown();
        }
    }
}
