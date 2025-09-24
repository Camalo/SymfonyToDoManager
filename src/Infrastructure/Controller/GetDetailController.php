<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\GetDetail\GetDetailRequest;
use App\Application\UseCase\GetDetail\GetDetailUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

// TODO::  requirements
#[Route('/api/tasks/{id}', name: 'detail', methods: ['GET'], requirements: ['id' => '\d+'])]
class GetDetailController extends AbstractController
{
    public function __construct(private GetDetailUseCase $useCase) {}

    public function __invoke(int $id): JsonResponse
    {
        $request = new GetDetailRequest($id);

        try {
            $response = ($this->useCase)($request);
        } catch (Throwable $e) {
            $responseCode = Response::HTTP_NOT_FOUND;

            if ($e instanceof AccessDeniedException) {
                $responseCode = Response::HTTP_FORBIDDEN;
            }

            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: $responseCode
            );
        }

        return new JsonResponse(
            data: $response,
            status: Response::HTTP_OK
        );
    }
}
