<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\UpdateTask\UpdateTaskRequest;
use App\Application\UseCase\UpdateTask\UpdateTaskUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

// TODO::  requirements
#[Route('/api/tasks/{id}', name: 'update', methods: ['PUT'], requirements: ['id' => '\d+'])]
class UpdateTaskController extends AbstractController
{
    public function __construct(private UpdateTaskUseCase $useCase) {}
    public function __invoke(int $id, Request $request)
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if ($data['title'] === null) {
            return new JsonResponse(
                ['error' => 'Required fields not submitted: email and/or password'],
                status: Response::HTTP_BAD_REQUEST
            );
        }

        $useCaseRequest = new UpdateTaskRequest(
            id: $id,
            title: $data['title'],
            description: $data['description'],
            dueDate: $data['dueDate'],
            priorityCode: $data['priorityCode']
        );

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
            status: Response::HTTP_OK
        );
    }
}
