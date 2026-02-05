<?php

namespace App\Security;

use App\Entity\ApiToken;
use App\Services\ApiToken\Repository\ApiTokenRepository;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class BearerAccessTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private ApiTokenRepository $repository
    ) {
    }

    public function getUserBadgeFrom(string $accessToken): UserBadge
    {
        /** @var ApiToken $tokenEntity */
        $tokenEntity = $this->repository->findValidByToken($accessToken);

        if (null === $tokenEntity) {
            throw new BadCredentialsException('Invalid credentials.');
        }

        $user = $tokenEntity->getUser();

        return new UserBadge(
            $user->getUserIdentifier(),
            fn() => $user
        );
    }
}
