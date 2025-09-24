<?

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\UseCase\GetDetail\GetDetailResponse;
use App\Application\UseCase\TaskList\TaskListResponse;
use App\Domain\Entity\Task;

interface TaskServiceInterface
{
    public function getTaskList(
        array $filters,
        int $page,
        int $perPage,
        string $sortBy,
        string $sort
    ): TaskListResponse;

    public function getTaskDetail(int $id): GetDetailResponse;

    public function createTask(Task $task): void;

    public function updateTask(Task $task): void;
    
    public function deleteTask(Task $task): void;
}
