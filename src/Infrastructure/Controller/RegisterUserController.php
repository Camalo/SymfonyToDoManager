<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\RegisterUser\RegisterUserRequest;
use App\Application\UseCase\RegisterUser\RegisterUserUseCase;
use LogicException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/api/auth/register', name: 'register', methods: ['POST'], requirements: ['page' => '\d+'])]
class RegisterUserController extends AbstractController
{
    public function __construct(private RegisterUserUseCase $useCase) {}


    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (
            $data['email'] === null
            || $data['password'] === null
            || $data['firstName'] === null
            || $data['lastName'] === null
        ) {
            return new JsonResponse(
                data: ['error' => 'Missing fields'],
                status: Response::HTTP_BAD_REQUEST
            );
        }

        $useCaseRequest = new RegisterUserRequest(
            email: $data['email'],
            plainPassword: $data['password'],
            firstName: $data['firstName'],
            middleName: $data['middleName'],
            lastName: $data['lastName']
        );

        //вызывает UseCase
        try {
            $response = ($this->useCase)($useCaseRequest);
        } catch (Throwable $e) {
            $responseCode = Response::HTTP_BAD_REQUEST;

            if ($e instanceof LogicException) {
                $responseCode = Response::HTTP_CONFLICT;
            }
            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: $responseCode
            );
        }

        return new JsonResponse(
            ['message' => $response->message],
            status: Response::HTTP_OK
        );
    }
}
