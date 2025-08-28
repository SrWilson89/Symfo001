<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PasswordController extends AbstractController
{
    #[Route('/password', name: 'app_password')]
    public function index(): Response
    {
        $password = $this->generatePassword(12);

        return $this->render('password/index.html.twig', [
            'password' => $password,
        ]);
    }

    #[Route('/password/generate', name: 'app_password_generate')]
    public function generate(): Response
    {
        $password = $this->generatePassword(12);

        // Devuelve la contraseña como texto plano en lugar de HTML
        return new Response($password);
    }

    private function generatePassword(int $length): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+-=[]{}|;:,.<>?';
        $charactersLength = strlen($characters);
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $password;
    }
}