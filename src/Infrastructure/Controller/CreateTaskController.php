<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\CreateTask\CreateTaskRequest;
use App\Application\UseCase\CreateTask\CreateTaskUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

#[Route('/api/tasks', name: 'create', methods: ['POST'])]
class CreateTaskController extends AbstractController
{

    public function __construct(private CreateTaskUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if ($data['title'] === null || $data['title'] === '') {
            return new JsonResponse(
                data: ['error' => 'Required fields not submitted: title'],
                status: Response::HTTP_BAD_REQUEST
            );
        }

        $useCaseRequest = new CreateTaskRequest(
            title: $data['title'],
            description: $data['description'],
            dueDate: $data['dueDate'],
            priorityCode: $data['priorityCode']
        );

        try {
            $response = ($this->useCase)($useCaseRequest);
        } catch (Throwable $e) {
            $responseCode = Response::HTTP_BAD_REQUEST;

            if ($e instanceof AccessDeniedException) {
                $responseCode = Response::HTTP_FORBIDDEN;
            }

            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: $responseCode
            );
        }
        // TODO:: Правильные ли коды статусов возвращаются
        return new JsonResponse(
            data: ['success' => $response->message],
            status: Response::HTTP_CREATED
        );
    }
}
