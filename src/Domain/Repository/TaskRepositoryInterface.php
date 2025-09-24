<?

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Task;

interface TaskRepositoryInterface
{

    /**
     * Найти задачу по id
     * @param int $id
     * @return Task|null
     */
    public function findById(int $id): ?Task;

    /**
     * Возвращает список задач с пагинацией и базовыми фильтрами.
     * 
     * @param array $filters  e.g. ['status' => TaskStatus::OPEN->value, 'ownerId' => 5]
     * @param int $page
     * @param int $perPage
     * 
     * @return array
     */
    public function find(
        array $filters,
        int $page,
        int $perPage,
        string $sortBy,
        string $sort
    ): array;

    /**
     * Создать или изменить задачу
     * 
     * @param \App\Domain\Entity\Task $task
     * 
     * @return void
     */
    public function save(Task $task): void;

    /**
     * Удалить задачу
     * 
     * @param \App\Domain\Entity\Task $task
     * 
     * @return void
     */
    public function delete(Task $task): void;

    /**
     * Посчитать общее количество элементов
     * 
     * @return int
     */
    public function count(array $filters): int;
}
