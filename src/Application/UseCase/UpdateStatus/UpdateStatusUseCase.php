<?

declare(strict_types=1);

namespace App\Application\UseCase\UpdateStatus;

use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Exception;
use LogicException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Workflow\StateMachine;
use Symfony\Component\Workflow\WorkflowInterface;

class UpdateStatusUseCase
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private TaskFactoryInterface $factory,
        private Security $security,
        #[Target('task.state_machine')]
        private WorkflowInterface $taskWorkflow,
    ) {}

    public function __invoke(UpdateStatusRequest $request): UpdateStatusResponse
    {
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }
        $task = $this->repository->findById($request->id);

        if (!$task) {
            throw new \OutOfBoundsException('Задача не найдена');
        }

        if (!$this->taskWorkflow->can(
            subject: $task,
            transitionName: $request->statusCode
        )) {
            throw new LogicException('Невозможно обновить статус');
        }

        $this->taskWorkflow->apply(
            subject: $task,
            transitionName: $request->statusCode
        );

        $task->markAsUpdated();

        $this->repository->save($task);

        return new UpdateStatusResponse('Статус задачи с id' . $task->getId() . ' обновлен на ' . $task->getStatus());
    }
}
