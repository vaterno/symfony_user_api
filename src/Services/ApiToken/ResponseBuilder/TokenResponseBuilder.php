<?php

namespace App\Services\ApiToken\ResponseBuilder;

use App\Services\ApiToken\DTO\ApiTokenOutputDto;
use App\Services\ApiToken\Resource\TokenResource;
use Symfony\Component\HttpFoundation\JsonResponse;

class TokenResponseBuilder
{
    public function __construct(
        protected TokenResource $tokenResource,
    ) {
    }

    public function getCreateResponse(ApiTokenOutputDto $userCreateDto, int $status = 200, array $headers = [], bool $isJson = true): JsonResponse
    {
        $result = $this->tokenResource->createToken($userCreateDto);

        return new JsonResponse($result, $status, $headers, $isJson);
    }
}
