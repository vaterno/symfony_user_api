<?php

namespace App\Services\User;

use App\Entity\User;
use App\Services\Role\Repository\RoleRepository;
use App\Services\User\DTO\UserCreateDto;
use App\Services\User\DTO\UserUpdateDto;
use App\Services\User\Event\UserCreatedEvent;
use App\Services\User\Factory\UserFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserEntityManagerService
{
    public function __construct(
        protected EntityManagerInterface $em,
        protected UserPasswordHasherInterface $hasher,
        protected RoleRepository $roleRepository,
        protected EventDispatcherInterface $eventDispatcher
    ) {
    }

    public function storeFromCreateDto(UserCreateDto $userCreateDto): User
    {
        $user = UserFactory::createUserFromCreateDto($userCreateDto);

        $user->setPass(
            $this->hasher->hashPassword($user, $user->getPass())
        );

        $this->em->persist($user);
        $this->em->flush();

        $this->eventDispatcher->dispatch(new UserCreatedEvent($user), UserCreatedEvent::NAME);

        return $user;
    }

    public function updateFromUpdateDto(User $user, UserUpdateDto $userUpdateDto): User
    {
        if (
            isset($userUpdateDto->login) &&
            $userUpdateDto->login != $user->getLogin()
        ) {
            $user->setLogin($userUpdateDto->login);
        }

        if (isset($userUpdateDto->pass)) {
            $newPassword = $this->hasher->hashPassword($user, $userUpdateDto->pass);

            if ($newPassword != $user->getPassword()) {
                $user->setPass($newPassword);
            }
        }

        if (
            isset($userUpdateDto->phone) &&
            $userUpdateDto->phone != $user->getPhone()
        ) {
            $user->setPhone($userUpdateDto->phone);
        }

        $this->em->flush();

        return $user;
    }

    public function delete(User $user): User
    {
        $this->em->remove($user);
        $this->em->flush();

        return $user;
    }
}
