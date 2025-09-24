<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\UpdateStatus\UpdateStatusRequest;
use App\Application\UseCase\UpdateStatus\UpdateStatusUseCase;
use LogicException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

// TODO::  requirements
#[Route('/api/tasks/{id}/status ', name: 'update_status', methods: ['PATCH'], requirements: ['id' => '\d+'])]
class UpdateStatusController extends AbstractController
{
    public function __construct(private UpdateStatusUseCase $useCase) {}
    public function __invoke(int $id, Request $request)
    {
        $data = json_decode($request->getContent(), true) ?? [];

        // TODO::  валидатор Symfony (Assert).
        // TODO санитация 
        if ($data['statusCode'] === null) {
            return new JsonResponse(
                data: ['error' => 'Required fields not submitted: statusCode'],
                status: Response::HTTP_BAD_REQUEST
            );
        }

        $useCaseRequest = new UpdateStatusRequest(
            id: $id,
            statusCode: $data['statusCode']
        );

        try {
            $response = ($this->useCase)($useCaseRequest);
        } catch (Throwable $e) {

            $responseCode = Response::HTTP_BAD_REQUEST;

            if ($e instanceof AccessDeniedException) {
                $responseCode = Response::HTTP_NOT_FOUND;
            }

            if ($e instanceof LogicException) {
                $responseCode = Response::HTTP_CONFLICT;
            }

            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: $responseCode
            );
        }

        return new JsonResponse(
            $response->message,
            status: Response::HTTP_OK
        );
    }
}
