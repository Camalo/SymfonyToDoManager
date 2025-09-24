<?

declare(strict_types=1);

namespace App\Application\Factory;

use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\ValueObject\TaskPriority;
use DateTime;

/**
 * Основная фабрика для создания сущностей Task
 */
class TaskFactory implements TaskFactoryInterface
{
    /**
     * Создать экземпляр Task на основе переданных параметров
     * для нового Task факт создания указать самостоятельно с помощью markAsCreated
     *
     * @param integer|null $id
     * @param string $title
     * @param User $owner
     * @param string|null $description
     * @param string|null $dueDate
     * @param string|null $statusCode
     * @param string|null $priorityCode
     * 
     * @return Task
     */
    public function create(
        ?int $id,
        string $title,
        User $owner,
        ?string $description = null,
        ?string $dueDate = null,
        ?string $statusCode = null,
        ?string $priorityCode = null
    ): Task {

        $priorityCode = $priorityCode ?? "normal";
        $priority = TaskPriority::fromKey($priorityCode);

        $task = new Task(
            id: $id,
            title: $title,
            owner: $owner,
            priority: $priority
        );

        if ($description !== null) {
            $task->updateDescription($description);
        }

        if ($dueDate !== null) {
            $dueDate = new DateTime($dueDate, new \DateTimeZone('UTC'));
            $task->updateDueDate($dueDate);
        }

        return $task;
    }
}
