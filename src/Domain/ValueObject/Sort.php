<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

/**
 * VO для хранения и валидации sort (порядок сортировки) для сортировки.
 */
class Sort
{
    private const WHITELIST = [
        'DESC',
        'ASC'
    ];

    private string $value;

    public function __construct(string $sort)
    {
        if (trim($sort) === '') {
            $this->setDefaultValue();
        } else {
            $this->assert($sort);
            $this->value = strtoupper($sort);
        }
    }

    public function getValue(): string
    {
        return $this->value;
    }

    private function assert(string $value): void
    {
        if (!in_array(strtoupper($value), self::WHITELIST)) {
            throw new \InvalidArgumentException('Invalid value for "sort": value must be "DESC", "ASC" or null');
        }
    }

    private function setDefaultValue()
    {
        $this->value = 'ASC';
    }
}
