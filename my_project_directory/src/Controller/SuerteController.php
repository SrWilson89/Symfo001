<?php
// src/Controller/SuerteController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Por convención, los controladores extienden la clase AbstractController
 * para tener acceso a métodos de ayuda como render(), redirectToRoute(), etc.
 */
class SuerteController extends AbstractController
{
    /**
     * Este método del controlador renderiza una plantilla Twig.
     * El comodín '{max}' se pasa automáticamente como el argumento $max.
     *
     * @param int $max El valor máximo para el número aleatorio.
     * @return Response El objeto Response con el HTML renderizado.
     */
    #[Route('/suerte/numero-con-vista/{max}', name: 'app_suerte_numero_con_vista')]
    public function numeroConVista(int $max): Response
    {
        $numero = random_int(0, $max);

        // Usamos el método `render()` para procesar la plantilla Twig.
        // Le pasamos el nombre de la plantilla y un array de datos
        // que estarán disponibles para la plantilla (en este caso, 'numero').
        return $this->render('suerte/numero.html.twig', [
            'numero' => $numero,
        ]);
    }
}