<?

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\UseCase\TaskList\TaskListRequest;
use App\Application\UseCase\TaskList\TaskListUseCase;
use App\Domain\ValueObject\Page;
use App\Domain\ValueObject\PerPage;
use App\Domain\ValueObject\Sort;
use App\Domain\ValueObject\SortBy;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Throwable;

#[Route('/api/tasks', name: 'list', methods: ['GET'])]
class TaskListController extends AbstractController
{
    public function __construct(
        private TaskListUseCase $useCase
    ) {}


    public function __invoke(Request $request)
    {
        try {
            $page = new Page($request->query->getInt('page'));
            $perPage = new PerPage($request->query->getInt('perPage'));
            $sortBy = new SortBy($request->query->getAlpha('sortBy'));
            $sort = new Sort($request->query->getAlpha('sort'));

            $useCaseRequest = new TaskListRequest(
                page: $page->getValue(),
                perPage: $perPage->getValue(),
                sortBy: $sortBy->getValue(),
                sort: $sort->getValue(),
                statusCode: null
            );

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

        return new JsonResponse(
            data: $response,
            status: Response::HTTP_OK
        );
    }
}
