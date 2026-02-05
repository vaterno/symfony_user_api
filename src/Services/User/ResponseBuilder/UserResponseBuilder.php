<?php

namespace App\Services\User\ResponseBuilder;

use App\Services\User\DTO\UserOutputDto;
use App\Services\User\Resource\UserResource;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserResponseBuilder
{
    public function __construct(
        protected UserResource $userResource,
    ) {
    }

    public function getShowResponse(UserOutputDto $outputDto, int $status = 200, array $headers = [], bool $isJson = true): JsonResponse
    {
        $result = $this->userResource->showUser($outputDto);

        return new JsonResponse($result, $status, $headers, $isJson);
    }

    public function getCreateResponse(UserOutputDto $userCreateDto, int $status = 200, array $headers = [], bool $isJson = true): JsonResponse
    {
        $result = $this->userResource->createUser($userCreateDto);

        return new JsonResponse($result, $status, $headers, $isJson);
    }

    public function getUpdateResponse(UserOutputDto $userCreateDto, int $status = 200, array $headers = [], bool $isJson = true): JsonResponse
    {
        $result = $this->userResource->updateUser($userCreateDto);

        return new JsonResponse($result, $status, $headers, $isJson);
    }
}
