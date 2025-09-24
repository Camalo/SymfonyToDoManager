<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\Page;
use PHPUnit\Framework\TestCase;

class PageTest extends TestCase
{

    public function testPage(): void
    {
        $page = new Page(1);

        $this->assertSame(
            expected: 1,
            actual: $page->getValue()
        );
    }

    public function testPageCannotBeZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Page(0);
    }

    public function testPageCannotBeNegative(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Page(-10);
    }
}
