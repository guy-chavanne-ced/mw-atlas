<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\User;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class LoggedUserProvider implements ProviderInterface
{
    public function __construct(
        private Security $security,
        private LoggerInterface $logger,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        /** @var User|UserInterface|null $user */
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            $this->logger->warning('No authenticated user found in CurrentUserProvider');
            return null;
        }

        $filteredRoles = array_filter($user->getRoles(), fn($role) => str_contains($role, 'ROLE'));
        $user->setRoles($filteredRoles);

        $this->logger->info(\sprintf('User roles : %s', json_encode($filteredRoles)));

        return $user;
    }
}
