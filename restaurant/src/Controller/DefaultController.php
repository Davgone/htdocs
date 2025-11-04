<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Flex\Response as FlexResponse;

class DefaultController extends AbstractController
{
    #[Route('/')]
    public function accueil(): Response
    {
        return new Response('Coucou Hibou!');
    }
}
