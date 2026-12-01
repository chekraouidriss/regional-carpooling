<?php

declare(strict_types=1);

namespace App\Tests;

use App\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Dotenv\Dotenv;

final class KernelTest extends TestCase
{
    public function testLeNoyauDemarre(): void
    {
        (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
        $kernel = new Kernel('test', true);
        $kernel->boot();

        try {
            self::assertTrue($kernel->getContainer()->has('doctrine'));
        } finally {
            $kernel->shutdown();
        }
    }
}
