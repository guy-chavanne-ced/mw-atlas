<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class SecurityController extends AbstractController
{
    #[Route("/login", name: "login", methods: [Request::METHOD_POST])]
    public function login(): Response
    {
        /* THIS CONTROLLER NEVER RESPOND */
        return $this->json('', Response::HTTP_OK);
    }
}
