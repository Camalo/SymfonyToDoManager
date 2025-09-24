<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

/**
 * VO для хранения и валидации sortBy (поле сортировки) для сортировки задач.
 */
class SortBy
{
    private const WHITELIST = [
        'createdAt',
        'updatedAt',
        'dueDate',
        'title'
    ];

    private string $value;

    public function __construct(string $sortBy)
    {
        if (trim($sortBy) === '') {
            $this->setDefaultValue();
        } else {
            $this->assert($sortBy);
            $this->value = $sortBy;
        }
    }

    public function getValue(): string
    {
        return $this->value;
    }

    private function assert(string $value): void
    {
        if (!in_array($value, self::WHITELIST)) {
            throw new \InvalidArgumentException('Invalid value for "sortBy": value must be "createdAt", "updatedAt", "dueDate", "title" or null');
        }
    }

    private function setDefaultValue()
    {
        $this->value = 'updatedAt';
    }
}
