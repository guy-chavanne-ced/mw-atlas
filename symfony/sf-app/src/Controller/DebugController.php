<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class DebugController extends AbstractController
{
    #[Route(path: '/api/debug', name: 'debug', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        return new JsonResponse('success');
    }
}
