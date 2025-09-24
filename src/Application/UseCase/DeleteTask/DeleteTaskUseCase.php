<?

declare(strict_types=1);

namespace App\Application\UseCase\DeleteTask;

use App\Application\Service\TaskServiceInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Bundle\SecurityBundle\Security;
use Exception;

class DeleteTaskUseCase
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private TaskServiceInterface $service,
        private Security $security
    ) {}

    public function __invoke(DeleteTaskRequest $request): DeleteTaskResponse
    {
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }

        $task = $this->repository->findById($request->id);

        if (!$task) {

            throw new \OutOfBoundsException('Задача не найдена');
        }

        $this->service->deleteTask($task);

        return new DeleteTaskResponse('Задача с id ' . $task->getId() . ' удалена');
    }
}
