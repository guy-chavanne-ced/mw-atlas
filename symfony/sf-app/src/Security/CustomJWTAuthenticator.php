<?php

namespace App\Security;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTExpiredEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTInvalidEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Lexik\Bundle\JWTAuthenticationBundle\Exception\ExpiredTokenException;
use Lexik\Bundle\JWTAuthenticationBundle\Exception\InvalidPayloadException;
use Lexik\Bundle\JWTAuthenticationBundle\Exception\InvalidTokenException;
use Lexik\Bundle\JWTAuthenticationBundle\Response\JWTAuthenticationFailureResponse;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWSProvider\JWSProviderInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\TokenExtractor\TokenExtractorInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class CustomJWTAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private JWTTokenManagerInterface $jwtManager,
        private EventDispatcherInterface $eventDispatcher,
        private TokenExtractorInterface $tokenExtractor,
        private JWSProviderInterface $jwsProvider,
        private UserProviderInterface $userProvider,
        private LoggerInterface $logger,
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return false !== $this->getTokenExtractor()->extract($request);
    }

    public function authenticate(Request $request): SelfValidatingPassport
    {
        $this->logger->info('!!!! authenticate');
        $token = $this->getTokenExtractor()->extract($request);

        $jws = $this->jwsProvider->load($token);
        if ($jws->isExpired()) {
            $this->logger->info('!!!! Expired JWT Token');
            throw new ExpiredTokenException('Expired JWT Token');
        }

        $payload = $this->jwtManager->parse($token);
        if (!$payload) {
            $this->logger->info('!!!! Invalid JWT Token');
            throw new InvalidTokenException('Invalid JWT Token');
        }

        $idClaim = $this->jwtManager->getUserIdClaim();

        if (!isset($payload[$idClaim])) {
            throw new InvalidPayloadException($idClaim);
        }

        return new SelfValidatingPassport(
            new UserBadge(
                $payload[$idClaim], // Ici, l'identifiant utilisateur (comme 'login' ou 'email')
                function ($userIdentifier) {
                    // Charger l'utilisateur avec le UserProvider configuré
                    return $this->userProvider->loadUserByIdentifier($userIdentifier);
                }
            )
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        $this->logger->info('!!!! success');

        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        $this->logger->info('!!!! failure');

        $errorMessage = strtr($exception->getMessageKey(), $exception->getMessageData());
        $response = new JWTAuthenticationFailureResponse($errorMessage);
        if ($exception instanceof ExpiredTokenException) {
            $event = new JWTExpiredEvent($exception, $response);
            $eventName = Events::JWT_EXPIRED;
        } else {
            $event = new JWTInvalidEvent($exception, $response);
            $eventName = Events::JWT_INVALID;
        }
        $this->eventDispatcher->dispatch($event, $eventName);
        return $event->getResponse();
    }

    public function getTokenExtractor(): ?TokenExtractorInterface
    {
        return $this->tokenExtractor;
    }
}
