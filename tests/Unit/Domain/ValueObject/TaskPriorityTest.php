<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\TaskPriority;
use PHPUnit\Framework\TestCase;

class TaskPriorityTest extends TestCase
{

    public function testTaskPriorityFromKey(): void
    {
        $priority = TaskPriority::fromKey('low');

        $this->assertSame(
            expected: 'low',
            actual: $priority->getKey()
        );

        $this->assertSame(
            expected: 1,
            actual: $priority->getValue()
        );

        $this->assertSame(
            expected: 'Низкий',
            actual: $priority->getLabel()
        );
    }

    public function testTaskPriorityFromInt(): void
    {
        $priority = TaskPriority::fromInt(2);

        $this->assertSame(
            expected: 'normal',
            actual: $priority->getKey()
        );

        $this->assertSame(
            expected: 2,
            actual: $priority->getValue()
        );

        $this->assertSame(
            expected: 'Обычный',
            actual: $priority->getLabel()
        );
    }

    public function testTaskPriorityInvalid(): void
    {
        
        $this->expectException(\InvalidArgumentException::class);

        TaskPriority::fromKey('extra');
    }
}
