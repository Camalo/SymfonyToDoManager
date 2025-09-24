<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\DeleteTask\DeleteTaskRequest;
use App\Application\UseCase\DeleteTask\DeleteTaskUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

// TODO::  requirements
#[Route('/api/tasks/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
class DeleteTaskController extends AbstractController
{

    public function __construct(private DeleteTaskUseCase $useCase) {}

    public function __invoke(int $id): JsonResponse
    {
        $useCaseRequest = new DeleteTaskRequest($id);

        try {
            $response = ($this->useCase)($useCaseRequest);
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
            data: $response->message,
            status: Response::HTTP_NO_CONTENT
        );
    }
}
