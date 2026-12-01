<?php

declare(strict_types=1);

namespace App\Tests;

use App\Repository\ProfileReviews;
use PHPUnit\Framework\TestCase;

final class ProfileReviewsTest extends TestCase
{
    public function testLaMoyenneEstAfficheeAuFormatFrancais(): void
    {
        self::assertSame('4,3', ProfileReviews::formatAverage(4.25));
        self::assertNull(ProfileReviews::formatAverage(null));
    }
}
