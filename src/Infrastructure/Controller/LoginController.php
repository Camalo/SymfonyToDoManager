<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\Login\LoginRequest;
use App\Application\UseCase\Login\LoginUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

// Invokable controller
#[Route('/api/auth/login', name: 'api_login', methods: ['POST'])]
class LoginController extends AbstractController
{
    public function __construct(private LoginUseCase $useCase) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if ($data['email'] === null || $data['password'] === null) {
            return new JsonResponse(
                data: ['error' => 'Required fields not submitted: email and/or password'],
                status: Response::HTTP_UNAUTHORIZED
            );
        }

        $useCaseRequest = new LoginRequest(
            email: $data['email'],
            plainPassword: $data['password'],
            ip: $request->getClientIp(),
            userAgent: $request->headers->get('User-Agent')
        );

        try {
            $response = ($this->useCase)($useCaseRequest);

            return new JsonResponse(
                [
                    'access_token' => $response->accessToken,
                    'refresh_token' => $response->refreshToken,
                    'token_type' => 'Bearer'
                ],
                status: Response::HTTP_OK
            );
        } catch (Throwable $e) {

            return new JsonResponse(
                data: ['error' => $e->getMessage()],
                status: Response::HTTP_UNAUTHORIZED
            );
        }
    }
}
