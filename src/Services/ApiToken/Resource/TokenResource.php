<?php

namespace App\Services\ApiToken\Resource;

use App\Services\ApiToken\DTO\ApiTokenOutputDto;
use Symfony\Component\Serializer\SerializerInterface;

class TokenResource
{
    public function __construct(
        protected SerializerInterface $serializer,
    ) {}

    public function createToken(ApiTokenOutputDto $apiTokenOutputDto): string
    {
        return $this->serializer->serialize([
            'token' => $apiTokenOutputDto->token,
            'expired_at' => $apiTokenOutputDto->expiredAt,
        ], 'json');
    }
}
