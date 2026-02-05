<?php

namespace App\Controller\Api;

use App\Entity\ApiToken;
use App\Services\Auth\DTO\LoginDto;
use App\Services\ApiToken\DTO\ApiTokenOutputDto;
use App\Services\ApiToken\Factory\ApiTokenFactory;
use App\Services\ApiToken\IssueApiTokenService;
use App\Services\ApiToken\ResponseBuilder\TokenResponseBuilder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/v1/api/token', name: 'v1_api_login_')]
final class TokenController extends AbstractController
{
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] LoginDto $loginDto,
        IssueApiTokenService $issueApiTokenService,
        TokenResponseBuilder $tokenResponseBuilder
    ): JsonResponse
    {
        /** @var ApiToken $tokenEntity */
        $tokenEntity = $issueApiTokenService->issue($loginDto);

        /** @var ApiTokenOutputDto $outputDto */
        $outputDto = ApiTokenFactory::createOutputDto($tokenEntity);

        return $tokenResponseBuilder->getCreateResponse($outputDto);
    }
}
