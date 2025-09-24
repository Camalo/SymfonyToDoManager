<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\PerPage;
use PHPUnit\Framework\TestCase;

class PerPageTest extends TestCase
{

    public function testPerPage(): void
    {
        $perPage = new PerPage(1);

        $this->assertSame(
            expected: 1,
            actual: $perPage->getValue()
        );
    }

    public function testPerPageCannotBeZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new PerPage(0);
    }

    public function testPerPageCannotBeNegative(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new PerPage(-1);
    }

    public function testPerPageExceedMaxLength(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new PerPage(101);
    }
}
