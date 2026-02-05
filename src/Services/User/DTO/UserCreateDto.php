<?php

namespace App\Services\User\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class UserCreateDto
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 8)]
    public ?string $login = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 8)]
    public ?string $phone = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 8)]
    public ?string $pass = null;
}
