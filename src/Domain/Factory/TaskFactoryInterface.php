<?

declare(strict_types=1);

namespace App\Domain\Factory;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use DateTime;

/**
 * Фабрика для создания сущностей Task.
 */
interface TaskFactoryInterface
{
    /**
     * Конструктор
     *
     * @param integer|null $id идентификатор задачи.
     * @param string $title заголовок задачи.
     * @param User $owner владелец задачи.
     * @param string|null $description описание задачи; может быть пустым.
     * @param string|null $dueDate дата выполнения задачи; для новой задачи не прошедшая дата.
     * @param string|null $statusCode статус задачи; допустимые значения: open, inProgress, done, canceled.
     * @param string|null $priorityCode приоритет задачи; допустимые значения: low, normal, high.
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
    ): Task;
}
