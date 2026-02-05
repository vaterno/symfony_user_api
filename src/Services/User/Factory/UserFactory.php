<?php

namespace App\Services\User\Factory;

use App\Entity\User;
use App\Services\User\DTO\UserCreateDto;
use App\Services\User\DTO\UserOutputDto;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<User>
 */
final class UserFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct(
        protected UserPasswordHasherInterface $hasher,
    ) {
    }

    #[\Override]
    public static function class(): string
    {
        return User::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $password = $this->hasher->hashPassword((new User()), '123456');

        return [
            'login' => self::faker()->userName(),
            'pass' => $password,
            'phone' => self::faker()->numerify('########'),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(User $user): void {})
        ;
    }

    public static function createOutputDto(User $user): UserOutputDto
    {
        $userOutputDto = new UserOutputDto();
        $userOutputDto->id = $user->getId();
        $userOutputDto->login = $user->getLogin();
        $userOutputDto->pass = $user->getPass();
        $userOutputDto->phone = $user->getPhone();

        return $userOutputDto;
    }

    public static function createUserFromCreateDto(UserCreateDto $userDto): User
    {
        $user = new User();

        $user->setLogin($userDto->login);
        $user->setPass($userDto->pass);
        $user->setPhone($userDto->phone);

        return $user;
    }
}
