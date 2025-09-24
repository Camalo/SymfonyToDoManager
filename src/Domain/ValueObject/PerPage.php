<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

use InvalidArgumentException;

/**
 * VO для хранения и валидации perPage (количества задач на странице) для пагинации.
 */
class PerPage
{
    private int $value;

    public function __construct(int $perPage)
    {
        $this->assert($perPage);
        $this->value = $perPage;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    private function assert(int $value): void
    {

        if ($value <= 0) {
            throw new InvalidArgumentException('Invalid value for "page": value must be an integer greater than zero');
        }

        if ($value > 100) {
            throw new InvalidArgumentException('Invalid value for "page": value must be an integer less than 1000');
        }
    }
}
