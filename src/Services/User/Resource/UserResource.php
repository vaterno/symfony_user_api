<?php

namespace App\Services\User\Resource;

use App\Services\User\DTO\UserOutputDto;
use Symfony\Component\Serializer\SerializerInterface;

class UserResource
{
    public function __construct(
        protected SerializerInterface $serializer,
    ) {}

    public function showUser(UserOutputDto $user): string
    {
        return $this->serializer->serialize($user, 'json', ['groups' => ['user:show']]);
    }

    public function createUser(UserOutputDto $user): string
    {
        return $this->serializer->serialize($user, 'json', ['groups' => ['user:create']]);
    }

    public function updateUser(UserOutputDto $user): string
    {
        return $this->serializer->serialize($user, 'json', ['groups' => ['user:update']]);
    }
}
