<?

declare(strict_types=1);

namespace App\Infrastructure\Service;

use App\Application\Service\TaskServiceInterface;
use App\Application\UseCase\GetDetail\GetDetailResponse;
use App\Application\UseCase\TaskList\TaskListResponse;
use App\Application\UseCase\TaskList\TaskResponse;
use App\Domain\Entity\Task;
use App\Domain\Repository\TaskRepositoryInterface;
use Exception;

class TaskService implements TaskServiceInterface
{

    public function __construct(
        private TaskRepositoryInterface $repository
    ) {}

    public function getTaskList(
        array $filters,
        int $page,
        int $perPage,
        string $sortBy,
        string $sort
    ): TaskListResponse {
        // Получить список задач. Только список Task[]
        $tasks = $this->repository->find(
            $filters,
            $page,
            $perPage,
            $sortBy,
            $sort
        );
        // Получить общее количество элементов
        $total = $this->repository->count($filters);
        // Сформировать и вернуть DTO
        $items = [];
        foreach ($tasks as $task) {
            $items[] = TaskResponse::fromEntity($task);
        }
        // Вохвращаем сразу TaskResponse
        return new TaskListResponse(
            items: $items,
            total: $total,
            page: $page,
            perPage: $perPage,
            pagesTotal: (int) ceil($total / $perPage)
        );
    }

    public function getTaskDetail(int $id): GetDetailResponse
    {
        $task = $this->repository->findById($id);

        if (!$task) {
            // TODO:: выбрасывать более подходящее исключение
            throw new Exception('Задача не найдена');
        }

        return GetDetailResponse::fromEntity($task);
    }
    public function createTask(Task $task): void
    {
        $this->repository->save($task);
    }

    public function updateTask(Task $task): void
    {
        $this->repository->save($task);
    }
    
    public function deleteTask(Task $task): void
    {
        $this->repository->delete($task);
    }

    
}
