<?php

namespace App\Services\User\DTO;

use Symfony\Component\Serializer\Attribute\Groups;

class UserOutputDto
{
    #[Groups(['user:create', 'user:update'])]
    public ?int $id = null;

    #[Groups(groups: ['user:show', 'user:create'])]
    public ?string $login = null;

    #[Groups(groups: ['user:show', 'user:create'])]
    public ?string $phone = null;

    #[Groups(groups: ['user:show', 'user:create'])]
    public ?string $pass = null;
}
