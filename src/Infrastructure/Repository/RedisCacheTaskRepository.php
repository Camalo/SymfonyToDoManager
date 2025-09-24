<?

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Repository\CacheTaskRepositotyInterface;


class RedisCacheTaskRepository implements CacheTaskRepositotyInterface
{

    private \Redis $redis;
    // Установить и Подключить Redis 
    public function __construct()
    {
       

        $this->redis = new \Redis();

        try {
            $this->redis->connect(
                $_ENV['REDIS_HOST'],
        (int) $_ENV['REDIS_PORT']
            );
        } catch (\Throwable $e) {
            throw new \Exception('Ошибка при подключении к Redis: ' . $e->getMessage());
        }
    }

    /**
     * Найти задачу по id
     * 
     * @param string $key
     * 
     * @return string|null
     */
    public function findById(string $key): ?string
    {
        $json = $this->redis->get($key);
        // TODO:: отрефакторить
        if ($json === false) {
            return null;
        }
        return $json;
    }

    /**
     * Возвращает список задач с пагинацией и базовыми фильтрами.
     * 
     * @param array $filters  e.g. ['status' => TaskStatus::OPEN->value, 'ownerId' => 5]
     * @param int $page
     * @param int $perPage
     * 
     * @return string|null
     */
    public function find(
        string $key
    ): ?string {
        $json = $this->redis->get($key);
        // TODO:: отрефакторить
        if ($json === false) {
            return null;
        }
        return $json;
    }

    /**
     * Создать или изменить задачу
     * 
     * @param string $key
     * @param string $value
     * @param int|null $ttl
     * 
     * @return void
     */
    public function save(string $key, string $value, ?int $ttl = null): void
    {
        $this->redis->set($key, $value);

        if ($ttl !== null) {
            $this->redis->expire($key, $ttl);
        }
    }

    /**
     * Удалить задачу
     * 
     * @param string $key
     * 
     * @return void
     */
    public function delete(string $key): void
    {
        $this->redis->del($key);
    }
}
