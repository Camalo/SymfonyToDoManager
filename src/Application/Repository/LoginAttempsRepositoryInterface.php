<?

declare(strict_types=1);

namespace App\Application\Repository;

/**
 * Класс для манипуляций и зранения попыток входа
 */
interface LoginAttempsRepositoryInterface
{
    /**
     * Undocumented function
     *
     * @param string $key
     * @return string
     */
    public function get(string $key): string;

    /**
     * Undocumented function
     *
     * @param string $key
     * @param [type] $value
     * @param [type] $ttl
     * @return void
     */
    public function set(string $key, $value, ?int $ttl = null): void;

    /**
     * Undocumented function
     *
     * @param string $key
     * @return void
     */
    public function deleteByKey(string $key): void;

    /**
     * Увеличение значения
     *
     * @param string $key
     * @param [type] $ttl
     * @return void
     */
    public function increment(string $key, ?int $ttl = null): void;

    /**
     * Проверка существования записи по ключу
     *
     * @param string $key
     * @return boolean
     */
    public function exists(string $key): bool;
}
