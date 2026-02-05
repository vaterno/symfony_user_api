<?php

namespace App\Services\Auth;

use App\Entity\User;
use App\Services\Auth\DTO\LoginDto;
use App\Services\User\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;

class AuthService
{
    public function __construct(
        protected UserRepository $userRepository,
        protected UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function authenticate(LoginDto $loginDto): User
    {
        /** @var User|null $user */
        $user = $this->userRepository->findByLogin($loginDto->login);

        if (empty($user)) {
            throw new UserNotFoundException();
        }

        if (!$this->passwordHasher->isPasswordValid($user, $loginDto->pass)) {
            throw new BadCredentialsException();
        }

        return $user;
    }
}
