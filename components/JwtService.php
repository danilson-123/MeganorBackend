<?php

namespace app\components;

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\Clock\SystemClock;
use Lcobucci\JWT\Validation\Constraint\ValidAt;
use Lcobucci\JWT\UnencryptedToken;
use DateTimeImmutable;

class JwtService
{
    private Configuration $config;

    public function __construct(string $secretKey)
    {
        $this->config = Configuration::forSymmetricSigner(
            new Sha256(),
            InMemory::base64Encoded($secretKey)
        );

        $this->config->setValidationConstraints(
            new ValidAt(SystemClock::fromUTC())
        );
    }

    public function generateToken(array $claims = [], int $expiresInSeconds = 3600): string
    {
        $now = new DateTimeImmutable();
        $builder = $this->config->builder()
            ->issuedBy('http://localhost')
            ->permittedFor('http://localhost')
            ->issuedAt($now)
            ->expiresAt($now->modify("+{$expiresInSeconds} seconds"))
            ->identifiedBy(bin2hex(random_bytes(8)));

        foreach ($claims as $key => $value) {
            $builder = $builder->withClaim($key, $value);
        }

        $token = $builder->getToken(
            $this->config->signer(),
            $this->config->signingKey()
        );

        return $token->toString();
    }

    /** ✅ Novo método: necessário no User.php */
    public function parseToken(string $token): UnencryptedToken
    {
        return $this->config->parser()->parse($token);
    }

    public function validateToken(string $token): bool
    {
        $parsed = $this->parseToken($token);

        return $this->config->validator()->validate(
            $parsed,
            ...$this->config->validationConstraints()
        );
    }

    public function getClaims(string $token): array
    {
        $parsed = $this->parseToken($token);
        return $parsed->claims()->all();
    }

    public function getConfig(): Configuration
    {
        return $this->config;
    }
}
