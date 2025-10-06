<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MeController extends AbstractController
{
    /**
     * @param Security $security
     * @return JsonResponse
     */
    #[Route(path: '/api/me', name: 'api_me', methods: [Request::METHOD_GET])]
    public function __invoke(Security $security): JsonResponse
    {
        $user = $security->getUser();

        if (!$user) {
            return $this->json(data: ['error' => 'Not authenticated'], status: Response::HTTP_UNAUTHORIZED);
        }

        return $this->json(data: [
            'email' => $user->getUserIdentifier(),
            'displayName' => $user->getDisplayName(),
            'roles' => $user->getRoles(),
        ]);
    }
}
