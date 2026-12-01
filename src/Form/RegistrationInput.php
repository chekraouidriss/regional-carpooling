<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class RegistrationInput
{
    public function __construct(
        #[Assert\NotBlank(message: 'Indiquez votre adresse électronique.')]
        #[Assert\Email(message: 'Indiquez une adresse électronique valide.')]
        #[Assert\Length(max: 180, maxMessage: 'L’adresse électronique est trop longue.')]
        public string $email,
        #[Assert\NotBlank(message: 'Indiquez un nom public.')]
        #[Assert\Length(max: 80, maxMessage: 'Le nom public est trop long.')]
        public string $displayName,
        #[Assert\Length(min: 12, max: 72, countUnit: Assert\Length::COUNT_BYTES,
            minMessage: 'Le mot de passe doit faire au moins 12 octets.',
            maxMessage: 'Le mot de passe doit faire au plus 72 octets.')]
        #[Assert\Regex(pattern: '/\x00/', match: false, message: 'Le mot de passe contient un caractère interdit.')]
        public string $password,
        public bool $canDrive,
    ) {
    }
}
