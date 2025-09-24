<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\SortBy;
use PHPUnit\Framework\TestCase;

class SortByTest extends TestCase
{
    public function testSortByCreatedAt(): void
    {
        $sortBy = new SortBy('createdAt');

        $this->assertSame('createdAt', $sortBy->getValue());
    }

    public function testSortByUpdatedAt(): void
    {
        $sortBy = new SortBy('updatedAt'); 

        $this->assertSame('updatedAt', $sortBy->getValue());
    }

    public function testSortByDueDate(): void
    {
        $sortBy = new SortBy('dueDate');

        $this->assertSame('dueDate', $sortBy->getValue());
    }

    public function testSortByTitle(): void
    {
        $sortBy = new SortBy('title');

        $this->assertSame('title', $sortBy->getValue());
    }

    public function testSortByInvalidValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SortBy('id');
    }

    public function testSortByIsCaseSensitive(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SortBy('DueDate');
    }

    public function testSortByWithSpaces(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SortBy(' title ');
    }
}
