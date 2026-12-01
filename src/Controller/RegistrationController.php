<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Form\RegistrationInput;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        ValidatorInterface $validator,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$request->isMethod('POST')) {
            return $this->render('account/register.html.twig');
        }

        if (!$this->isCsrfTokenValid('register', $request->request->getString('_csrf_token'))) {
            return $this->render('account/register.html.twig', [
                'errors' => ['Le formulaire a expiré. Veuillez réessayer.'],
            ], new Response(status: Response::HTTP_BAD_REQUEST));
        }

        $input = new RegistrationInput(
            Account::normalizeEmail($request->request->getString('email')),
            trim($request->request->getString('display_name')),
            $request->request->getString('password'),
            $request->request->getString('can_drive') === '1',
        );
        $errors = [];
        foreach ($validator->validate($input) as $error) {
            $errors[] = $error->getMessage();
        }
        if ($errors !== []) {
            return $this->render('account/register.html.twig', [
                'errors' => $errors,
                'email' => $input->email,
                'display_name' => $input->displayName,
                'can_drive' => $input->canDrive,
            ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        $account = new Account($input->email, $input->displayName, $input->canDrive);
        $account->setPasswordHash($hasher->hashPassword($account, $input->password));
        $entityManager->persist($account);
        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            // L’unicité MySQL couvre également les inscriptions simultanées.
        }

        $this->addFlash('info', 'La demande a été traitée. Vous pouvez essayer de vous connecter.');

        return $this->redirectToRoute('app_register', status: Response::HTTP_SEE_OTHER);
    }
}
