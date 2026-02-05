<?php

namespace App\Services\ApiToken;

use App\Entity\ApiToken;
use App\Entity\User;
use App\Services\ApiToken\Factory\ApiTokenFactory;
use App\Services\Auth\AuthService;
use App\Services\Auth\DTO\LoginDto;
use Doctrine\ORM\EntityManagerInterface;

class IssueApiTokenService
{
    public function __construct(
        protected AuthService $authService,
        protected EntityManagerInterface $em,
        protected ApiTokenGeneratorService $tokenGenerator
    ) {}

    public function issue(LoginDto $loginDto): ApiToken
    {
        /** @var User $user */
        $user = $this->authService->authenticate($loginDto);

        /** @var ApiToken $apiToken */
        $apiTokenEntity = ApiTokenFactory::createToken(
            $this->tokenGenerator->generate(),
            $user
        );

        $user->addApiToken($apiTokenEntity);
        $this->em->flush();

        return $apiTokenEntity;
    }
}
