<?php

namespace App\Services\User\Event;

use App\Entity\User;

class UserCreatedEvent
{
    public const NAME = 'user.created';

    public function __construct(
        protected User $user,
    ) {
    }

    public function getUser(): User
    {
        return $this->user;
    }
}
