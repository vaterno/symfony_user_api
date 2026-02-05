<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Services\User\DTO\{
    UserCreateDto,
    UserUpdateDto
};
use App\Services\User\Factory\UserFactory;
use App\Services\User\ResponseBuilder\UserResponseBuilder;
use App\Services\User\UserEntityManagerService;
use App\Services\User\Voter\UserCrudVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/v1/api/users', name: 'v1_api_users_')]
final class UserController extends AbstractController
{
    #[Route('/{id<\d+>}', methods: ['GET'], name: 'show')]
    #[IsGranted(UserCrudVoter::GET, 'user')]
    public function show(
        User $user,
        UserResponseBuilder $userResponseBuilder
    ): JsonResponse {
        $outputDto = UserFactory::createOutputDto($user);

        return $userResponseBuilder->getShowResponse($outputDto);
    }

    #[Route('', methods: ['POST'], name: 'create')]
    public function create(
        #[MapRequestPayload] UserCreateDto $userCreateDto,
        UserResponseBuilder $userResponseBuilder,
        UserEntityManagerService $userEntityManagerService,
    ): JsonResponse {
        /** @var User $user */
        $user = $userEntityManagerService->storeFromCreateDto($userCreateDto);
        $outputDto = UserFactory::createOutputDto($user);

        return $userResponseBuilder->getCreateResponse($outputDto);
    }

    #[Route('/{id}', methods: ['PUT'], name: 'update')]
    #[IsGranted(UserCrudVoter::UPDATE, 'user')]
    public function update(
        User $user,
        #[MapRequestPayload] UserUpdateDto $userUpdateDto,
        UserResponseBuilder $userResponseBuilder,
        UserEntityManagerService $userEntityManagerService,
    ): JsonResponse {
        /** @var User $user */
        $user = $userEntityManagerService->updateFromUpdateDto($user, $userUpdateDto);
        $outputDto = UserFactory::createOutputDto($user);

        return $userResponseBuilder->getUpdateResponse($outputDto);
    }

    #[Route('/{id}', methods: ['DELETE'], name: 'delete')]
    #[IsGranted(UserCrudVoter::DELETE, 'user')]
    public function delete(
        User $user,
        UserEntityManagerService $userEntityManagerService,
    ): JsonResponse {
        $userEntityManagerService->delete($user);

        return new JsonResponse(null, 200);
    }
}
