<?php

namespace App\Services\ApiToken\DTO;

use Symfony\Component\Serializer\Attribute\Groups;

class ApiTokenOutputDto
{
    #[Groups(['user:create', 'apitoken:create'])]
    public string $token;

    #[Groups(['user:create', 'apitoken:create'])]
    public int $expiredAt;
}
