<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\User;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\TokenExtractor\TokenExtractorInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class MeProvider implements ProviderInterface
{
    #[Required] public Security $security;
    #[Required] public TokenExtractorInterface $tokenExtractor;
    #[Required] public JWTTokenManagerInterface $jwtManager;
    #[Required] public NormalizerInterface $normalizer;
    #[Required] public LoggerInterface $logger;

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        /** @var User $user */
        $user = $this->security->getToken()->getUser();

        $this->logger->info(json_encode($user->getRoles()));

        $user->setRoles(
            array_filter($user->getRoles(), function ($role) {
                return str_contains($role, 'ROLE_FRONT_HP');
            })
        );

        return $user;
    }
}
