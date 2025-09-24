<?

declare(strict_types=1);

namespace App\Application\Repository;

/**
 * Кэш
 */
interface CacheTaskRepositotyInterface
{
    /**
     * Найти задачу по id в кэше
     * 
     * @param string $key
     * 
     * @return string|null
     */
    public function findById(string $key): ?string;

    /**
     * Возвращает список задач с пагинацией и базовыми фильтрами.
     * 
     * @param array $filters  e.g. ['status' => 'open', 'ownerId' => 5]
     * @param int $page
     * @param int $perPage
     * 
     * @return string|null
     */
    public function find(
        string $key
    ): ?string;

    /**
     * Создать или изменить задачу в кэше
     * 
     * @param string $key
     * @param string $value
     * @param int|null $ttl
     * 
     * @return void
     */
    public function save(string $key, string $value, ?int $ttl = null): void;

    /**
     * Удалить задачу из кэша
     * 
     * @param string $key
     * 
     * @return void
     */
    public function delete(string $key): void;
}
