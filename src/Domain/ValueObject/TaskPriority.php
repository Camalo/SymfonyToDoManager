<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

use InvalidArgumentException;

/**
 * Undocumented class
 */
final class TaskPriority
{
    public const LOW = 1;
    public const NORMAL = 2;
    public const HIGH = 3;

    private string $key;

    private int $value;
    private string $label;

    private const MAP = [
        1 => 'Низкий',
        2 => 'Обычный',
        3 => 'Высокий',
    ];

    private const KEYS = [
        'low' => 1,
        'normal' => 2,
        'high' => 3,
    ];

    private const VALUES = [
        1 => 'low',
        2 => 'normal',
        3 => 'high'
    ];

    private function __construct(
        string $key,
        int $value,
        string $label
    ) {
        $this->key = $key;
        $this->value = $value;
        $this->label = $label;
    }

    /**
     * Создание объекта на основе целочисленного ключа. Целочисленный ключ хранится в базе данных
     *
     * @param integer $value
     * @return self
     */
    public static function fromInt(int $value): self
    {
        return new self(
            key: self::VALUES[$value],
            value: $value,
            label: self::MAP[$value]
        );
    }

    /**
     * Создание объекта на основе переданного строкового ключа. Строковый ключ для удобства создания
     *
     * @param string $key
     * @return self
     */
    public static function fromKey(string $key): self
    {
        if (!isset(self::KEYS[$key])) {
            throw new InvalidArgumentException('There is no priority with such a key');
        }

        $value = self::KEYS[$key];
        return new self(
            $key,
            $value,
            self::MAP[$value]
        );
    }

    /**
     * Получить строковый ключ
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * Получить целочисленный ключ
     *
     * @return integer
     */
    public function getValue(): int
    {
        return $this->value;
    }

    /**
     * Получить название приоритета на руском
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
}
