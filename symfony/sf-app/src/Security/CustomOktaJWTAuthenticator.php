<?php

namespace App\Security;

use Lcobucci\Clock\SystemClock;
use Lcobucci\JWT\Encoding\JoseEncoder;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Lcobucci\JWT\Token\Parser;
use Lcobucci\JWT\UnencryptedToken;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;
use Lcobucci\JWT\Validation\Constraint\PermittedFor;
use Lcobucci\JWT\Validation\Constraint\SignedWith;
use Lcobucci\JWT\Validation\Validator;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

class CustomOktaJWTAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly UserProviderInterface $userProvider,
        private readonly string $oktaDomain,
        private readonly bool $verifyPeer = true,
        private readonly bool $verifyHost = true,
    ) {
    }

    public function supports(Request $request): ?bool
    {
        $authHeader = $request->headers->get('Authorization');
        return $authHeader && str_starts_with($authHeader, 'Bearer ');
    }

    public function authenticate(Request $request): Passport
    {
        $authHeader = $request->headers->get('Authorization');
        $jwt = substr($authHeader, 7);

        $header = json_decode(base64_decode(strtr(explode('.', $jwt)[0], '-_', '+/')), true);
        if (!isset($header['kid'])) {
            throw new AuthenticationException('Missing kid in JWT header');
        }
        $kid = $header['kid'];

        $publicKeyPem = $this->getPublicKeyFromKid($kid);
        if (trim($publicKeyPem) === '') {
            throw new AuthenticationException('Public key is empty');
        }

        $parser = new Parser(new JoseEncoder());
        $token = $parser->parse($jwt);
        if (!$token instanceof UnencryptedToken) {
            throw new AuthenticationException('Invalid JWT format');
        }

        $signer = new Sha256();
        $key = InMemory::plainText($publicKeyPem);

        $validator = new Validator();
        $constraints = [
            new IssuedBy($this->oktaDomain),
            new PermittedFor('api://default'),
            new LooseValidAt(new SystemClock(new \DateTimeZone('UTC'))),
            new SignedWith($signer, $key),
        ];

        if (!$validator->validate($token, ...$constraints)) {
            throw new AuthenticationException('Invalid JWT signature or claims');
        }

        $username = $token->claims()->get('sub');

        return new SelfValidatingPassport(
            new UserBadge($username, fn($id) => $this->userProvider->loadUserByIdentifier($id))
        );
    }

    private function getPublicKeyFromKid(string $kid): string
    {
        $client = HttpClient::create([
            'verify_peer' => $this->verifyPeer,
            'verify_host' => $this->verifyHost,
        ]);

        $response = $client->request(Request::METHOD_GET, \sprintf('%s/v1/keys', $this->oktaDomain));
        $jwks = $response->toArray();

        if (!isset($jwks['keys']) || !is_array($jwks['keys'])) {
            throw new AuthenticationException('Invalid JWKS response');
        }

        foreach ($jwks['keys'] as $jwk) {
            if ($jwk['kid'] === $kid && $jwk['kty'] === 'RSA') {
                if (empty($jwk['n']) || empty($jwk['e'])) {
                    throw new AuthenticationException("Missing modulus or exponent for kid {$kid}");
                }
                return $this->convertJwkToPem($jwk['n'], $jwk['e']);
            }
        }

        throw new AuthenticationException("Public key not found for kid {$kid}");
    }

    private function convertJwkToPem(string $n, string $e): string
    {
        $modulus = $this->base64UrlDecode($n);
        $exponent = $this->base64UrlDecode($e);

        $modulusEnc = \sprintf("\x02%s%s", $this->encodeLength(strlen($modulus)), $modulus);
        $exponentEnc = \sprintf("\x02%s%s", $this->encodeLength(strlen($exponent)), $exponent);
        $rsaPublicKey = \sprintf(
            "\x30%s%s%s",
            $this->encodeLength(strlen($modulusEnc . $exponentEnc)),
            $modulusEnc,
            $exponentEnc
        );

        $rsaBitString = \sprintf("\x03%s\x00%s", $this->encodeLength(strlen($rsaPublicKey) + 1), $rsaPublicKey);

        $rsaOID = "\x30\x0D\x06\x09\x2A\x86\x48\x86\xF7\x0D\x01\x01\x01\x05\x00";
        $sequence = \sprintf(
            "\x30%s%s%s",
            $this->encodeLength(strlen($rsaOID . $rsaBitString)),
            $rsaOID,
            $rsaBitString
        );

        return "-----BEGIN PUBLIC KEY-----\n" .
            chunk_split(base64_encode($sequence), 64) .
            "-----END PUBLIC KEY-----\n";
    }

    private function encodeLength(int $length): string
    {
        if ($length <= 0x7F) {
            return chr($length);
        }
        $temp = ltrim(pack('N', $length), "\x00");
        return chr(0x80 | strlen($temp)) . $temp;
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new Response(
            json_encode(['error' => $exception->getMessage()]),
            Response::HTTP_UNAUTHORIZED,
            ['Content-Type' => 'application/json']
        );
    }
}
