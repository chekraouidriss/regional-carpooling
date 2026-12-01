<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Account;
use PHPUnit\Framework\TestCase;

final class AccountTest extends TestCase
{
    public function testUnConducteurPeutAussiReserver(): void
    {
        $account = new Account(' MEMBRE@EXAMPLE.TEST ', ' Membre ', true);
        self::assertSame('membre@example.test', $account->getUserIdentifier());
        self::assertSame('Membre', $account->getDisplayName());
        self::assertSame(['ROLE_DRIVER', 'ROLE_USER', 'ROLE_PASSENGER'], $account->getRoles());
    }

    public function testUnPassagerNeRecoitPasLesDroitsConducteur(): void
    {
        $account = new Account('membre@example.test', 'Membre');
        self::assertSame(['ROLE_USER', 'ROLE_PASSENGER'], $account->getRoles());
    }
}
