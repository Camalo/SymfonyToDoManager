<?

declare(strict_types=1);

namespace App\Application\Factory;

use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\ValueObject\TaskPriority;
use DateTime;
use ReflectionClass;

/**
 * Фабрика для создания сущностей Task; используется строго для тестов
 */
class TestTaskFactory implements TaskFactoryInterface
{
    private $reflection = null;

    /**
     * Создать экземпляр Task на основе переданных параметров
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

        if ($statusCode !== null) {
            $task->setStatus($statusCode);
        }

        return $task;
    }

    /**
     * Изменить дату создания задачи. Только для тестов
     *
     * @param Task $task
     * @param string $newDate
     * @return void
     */
    public function changeCreatedAt(Task $task, DateTime $newDate): void
    {
        if ($this->reflection === null) {
            $this->reflection = new ReflectionClass(Task::class);
        }

        $property = $this->reflection->getProperty('createdAt');
        $property->setAccessible(true);
        $property->setValue($task, $newDate);
        // Здесь наверное снова нужно setAccessible(false)
    }

    /**
     * Изменить дату редактирования задачи. Только для тестов
     *
     * @param Task $task
     * @param string $newDate
     * @return void
     */
    public function changeUpdatedAt(Task $task, DateTime $newDate): void
    {
        if ($this->reflection === null) {
            $this->reflection = new ReflectionClass(Task::class);
        }

        $property = $this->reflection->getProperty('updatedAt');
        $property->setAccessible(true);
        $property->setValue($task, $newDate);
        // Здесь наверное снова нужно setAccessible(false)
    }
}
