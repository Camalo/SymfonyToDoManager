<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

use InvalidArgumentException;

/**
 * VO для хранения и валидации page (страницы) для пагинации.
 */
class Page
{
    private int $value;

    public function __construct(int $page)
    {
        $this->assert($page);
        $this->value = $page;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    private function assert(int $value): void
    {
        // только целое положительное число
        if ($value <= 0) {
            throw new InvalidArgumentException('Invalid value for "page": value must be an integer greater than zero');
        }

        if ($value > 1000) {
            throw new InvalidArgumentException('Invalid value for "page": value must be an integer less than 1000');
        }
    }
}
