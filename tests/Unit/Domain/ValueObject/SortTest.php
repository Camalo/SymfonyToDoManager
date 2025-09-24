<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\Sort;
use PHPUnit\Framework\TestCase;

class SortTest extends TestCase
{

    public function testSortAsc(): void
    {
        $sort = new Sort('ASC');

        $this->assertSame(
            expected: 'ASC',
            actual: $sort->getValue()
        );
    }

    public function testSortDesc(): void
    {
        
        $sort = new Sort('DESC');

        $this->assertSame(
            expected: 'DESC',
            actual: $sort->getValue()
        );
    }

    public function testSortIsNotCaseSensitive(): void
    {
        
        $sort = new Sort('desc');

        $this->assertSame(
            expected: 'DESC',
            actual: $sort->getValue()
        );
    }

    public function testSortInvalidValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Sort('abc');
    }

    public function testSortWithSpaces(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Sort(' asc');
    }
}
