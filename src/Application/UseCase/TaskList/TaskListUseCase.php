<?

declare(strict_types=1);

namespace App\Application\UseCase\TaskList;

use App\Application\Service\TaskServiceInterface;
use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class TaskListUseCase
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private TaskFactoryInterface $factory,
        private TaskServiceInterface $service,
        private Security $security
    ) {}

    public function __invoke(TaskListRequest $request): TaskListResponse
    {
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }

        $filters = [
            'owner' => $user
        ];

        if ($request->statusCode !== null && !empty($request->statusCode)) {
            $filters['status'] = $request->statusCode;
        }

        return $this->service->getTaskList(
            $filters,
            $request->page,
            $request->perPage,
            $request->sortBy,
            $request->sort
        );
    }
}
