<?

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Repository\LoginAttempsRepositoryInterface;

class RedisLoginAttempsRepository implements LoginAttempsRepositoryInterface
{
    private \Redis $redis;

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

    public function get(string $key): string
    {
        return $this->redis->get($key);
    }

    public function set(string $key, $value, ?int $ttl = null): void
    {
        $this->redis->set($key, $value);

        if ($ttl !== null) {
            $this->redis->expire($key, $ttl);
        }
    }

    public function deleteByKey(string $key): void
    {
        $this->redis->del($key);
    }

    public function increment(string $key, ?int $ttl = null): void
    {
        // «скользящее окно» (15 минут от последней ошибки) → TTL обновляется на каждый increment.

        if ($this->redis->get($key) === "") {
            $this->redis->set($key, 0);
        }

        $value =  $this->redis->incr($key);

        if ($ttl && $value == 1) {
            $this->redis->expire($key, $ttl);
        }
    }

    public function exists(string $key): bool
    {
        return $this->redis->exists($key) === 1;
    }
}
