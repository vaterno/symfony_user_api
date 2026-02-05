<?php

namespace App\Services\ApiToken\Factory;

use App\Entity\ApiToken;
use App\Entity\User;
use App\Services\ApiToken\ApiTokenGeneratorService;
use App\Services\ApiToken\DTO\ApiTokenOutputDto;
use App\Services\User\Factory\UserFactory;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<ApiToken>
 */
final class ApiTokenFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct(
        protected ApiTokenGeneratorService $apiTokenGenerator,
    )
    {}

    #[\Override]
    public static function class(): string
    {
        return ApiToken::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'expiredAt' => new \DateTimeImmutable('+1 month'),
            'token' => $this->apiTokenGenerator->generate(),
            'user' => UserFactory::new(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(ApiToken $apiToken): void {})
        ;
    }

    public static function createToken(?string $token = null, ?User $user = null): ApiToken
    {
        $tokenEntity = new ApiToken();
        $tokenEntity->setToken($token);
        $tokenEntity->setExpiredAt(new \DateTimeImmutable('+1 month'));

        if (!empty($user)) {
            $tokenEntity->setUser($user);
        }

        return $tokenEntity;
    }

    public static function createOutputDto(ApiToken $apiTokenEntity): ApiTokenOutputDto
    {
        $apiTokenOutputDto = new ApiTokenOutputDto();
        $apiTokenOutputDto->token = $apiTokenEntity->getToken();
        $apiTokenOutputDto->expiredAt = $apiTokenEntity->getExpiredAt()->getTimestamp();

        return $apiTokenOutputDto;
    }
}
