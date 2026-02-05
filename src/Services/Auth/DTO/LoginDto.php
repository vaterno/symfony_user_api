<?php

namespace App\Services\Auth\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class LoginDto
{
    #[Assert\NotBlank]
    public ?string $login = null;

    #[Assert\NotBlank()]
    public ?string $pass = null;
}
