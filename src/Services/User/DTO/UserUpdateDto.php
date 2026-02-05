<?php

namespace App\Services\User\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class UserUpdateDto
{
    #[Assert\Length(max: 8)]
    public ?string $login = null;

    #[Assert\Length(max: 8)]
    public ?string $phone = null;

    #[Assert\Length(max: 8)]
    public ?string $pass = null;
}
