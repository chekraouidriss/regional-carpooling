<?php

declare(strict_types=1);

namespace App\Tests;

use App\Form\RegistrationInput;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

final class RegistrationInputTest extends TestCase
{
    public function testLesChampsInvalidesSontRefuses(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $input = new RegistrationInput('invalide', '', 'court', false);

        self::assertCount(3, $validator->validate($input));
    }

    public function testLesChampsValidesSontAcceptes(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $input = new RegistrationInput('membre@example.test', 'Membre', str_repeat('a', 18), true);

        self::assertCount(0, $validator->validate($input));
    }
}
