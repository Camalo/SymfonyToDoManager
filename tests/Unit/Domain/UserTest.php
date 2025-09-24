<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use App\Domain\Entity\User;
use App\Domain\ValueObject\FullName;
use PHPUnit\Framework\TestCase;

class UserTest  extends TestCase
{
    public function testUser(): void
    {
        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Павел',
                lastName: 'Александрович',
                middleName: null
            )
        );

        $user->updatePassword('$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        $user->markAsCreated();

        $this->assertSame(
            expected: ['ROLE_USER'],
            actual: $user->getRoles()
        );

        $this->assertInstanceOf(
            expected: \DateTime::class,
            actual: $user->getCreatedAt()
        );
    }

    public function testUserWithWrongPasswordHash(): void
    {
        $user = new User(
            id: 1,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Лидия',
                middleName: 'Ивановна',
                lastName: 'Штейн'
            )
        );

        $this->expectException(\InvalidArgumentException::class);

        $user->updatePassword('');
    }

    public function testUserWithWrongRole(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new User(
            id: 1,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Лидия',
                middleName: 'Ивановна',
                lastName: 'Штейн'
            ),
            roles: ['WRONG_ROLE']
        );
    }

    public function testEmailWithWrongFormat(): void
    {

        $this->expectException(\InvalidArgumentException::class);

        new User(
            id: 1,
            email: 'test@mailru',
            name: new FullName(
                firstName: 'Лидия',
                middleName: 'Ивановна',
                lastName: 'Штейн'
            ),
            roles: ['WRONG_ROLE']
        );
    }

    public function testEmailWithWrongDomain(): void
    {

        $this->expectException(\InvalidArgumentException::class);

        new User(
            id: 1,
            email: 'test@invalid.ru',
            name: new FullName(
                firstName: 'Лидия',
                middleName: 'Ивановна',
                lastName: 'Штейн'
            ),
            roles: ['WRONG_ROLE']
        );
    }
}
