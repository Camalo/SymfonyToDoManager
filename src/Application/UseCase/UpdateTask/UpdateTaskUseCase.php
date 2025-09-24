<?

namespace App\Application\UseCase\UpdateTask;

use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\ValueObject\TaskPriority;
use DateTime;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateTaskUseCase
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private TaskFactoryInterface $factory,
        private Security $security
    ) {}

    public function __invoke(UpdateTaskRequest $request): UpdateTaskResponse
    {
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }

        $task = $this->repository->findById($request->id);

        if ($task === null) {
            throw new \OutOfBoundsException('Задача не найдена');
        }

        $task
            ->updateTitle($request->title)
            ->updateDescription($request->description)
            ->updateDueDate($request->dueDate !== null ? new DateTime($request->dueDate) : null)
            ->updatePriority(TaskPriority::fromKey($request->priorityCode))
            ->markAsUpdated();

        $this->repository->save($task);

        return new UpdateTaskResponse('Задача с ' . $task->getId() . ' была успешно обновлена');
    }
}
