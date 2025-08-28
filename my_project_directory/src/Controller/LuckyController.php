<?php
// src/Controller/LuckyController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Los controladores, como este, son el "cerebro" de tu aplicación. 
 * Se encargan de procesar las peticiones HTTP y retornar una respuesta.
 * La convención es que el nombre de la clase termine en "Controller".
 */
class LuckyController extends AbstractController
{
    /**
     * El atributo #[Route] mapea una URL a este método del controlador.
     * La URL a la que responderá es "/lucky/number/{min}/{max}".
     * Los valores entre llaves ({min} y {max}) son parámetros que se extraen de la URL.
     * El parámetro 'name' ('app_lucky_number') es un identificador único para la ruta,
     * útil para generar URLs más adelante.
     */
    #[Route('/lucky/number/{min}/{max}', name: 'app_lucky_number')]
    public function number(int $max, int $min): Response
    {
        /**
         * El tipo de dato (int) en los argumentos del método asegura que Symfony 
         * convierta automáticamente los parámetros de la URL a números enteros.
         * 'random_int' genera un número entero criptográficamente seguro entre los valores dados.
         */
        $number = random_int($min, $max);

        /**
         * El método 'generateUrl' es un helper del AbstractController.
         * Su primer argumento es el nombre de la ruta ('app_lucky_number')
         * y el segundo son los parámetros para construir la URL.
         * Esto genera la URL completa para el enlace 'Generar nuevo'.
         */
        $url = $this->generateUrl('app_lucky_number', ['min' => 0, 'max' => 10]);

        /**
         * El controlador debe retornar siempre un objeto 'Response'.
         * En este caso, creamos una respuesta simple con contenido HTML.
         * Puedes usar este método si el contenido es muy simple, pero para páginas complejas,
         * es mejor usar el método 'render()' para las plantillas.
         */
        return new Response(
            '<html><body>Número de la suerte: '.$number.'<br><a href="'.$url.'">Generar nuevo</a></body></html>'
        );
    }
}
