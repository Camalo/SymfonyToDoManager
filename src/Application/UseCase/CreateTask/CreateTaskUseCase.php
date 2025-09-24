<?

declare(strict_types=1);

namespace App\Application\UseCase\CreateTask;

use App\Application\Service\TaskServiceInterface;
use App\Domain\Factory\TaskFactoryInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Exception;

class CreateTaskUseCase
{
    public function __construct(
        private TaskServiceInterface $service,
        private TaskFactoryInterface $factory,
        private Security $security
    ) {}

    public function __invoke(CreateTaskRequest $request): CreateTaskResponse
    {
        // TODO:: А правило «дата должна быть в будущем» вынести на UseCase уровня создания (TaskCreateUseCase).
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }

        $task = $this->factory->create(
            id: null,
            title: $request->title,
            owner: $user,
            description: $request->description,
            dueDate: $request->dueDate,
            priorityCode: $request->priorityCode
        );

        $task->markAsCreated();

        $this->service->createTask($task);

        return new CreateTaskResponse('Задача с id ' .  $task->getId() . ' успешно создана');
    }
}
