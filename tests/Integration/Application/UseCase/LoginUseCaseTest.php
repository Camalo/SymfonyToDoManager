<?

declare(strict_types=1);

namespace App\Tests\Integration\Application\UseCase;

use App\Application\UseCase\Login\LoginRequest;
use App\Application\UseCase\Login\LoginResponse;
use App\Application\UseCase\Login\LoginUseCase;
use App\Domain\Entity\User;
use App\Domain\ValueObject\FullName;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Throwable;

class LoginUseCaseTest extends KernelTestCase
{
    private $useCase;
    private $redis;

    public function setUp(): void
    {
        self::bootKernel();

        $this->useCase = self::getContainer()->get(LoginUseCase::class);
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->redis = new \Redis();

        try {
            $this->redis->connect(
                $_ENV['REDIS_HOST'],
                (int) $_ENV['REDIS_PORT']
            );
        } catch (Throwable $e) {
            throw new \Exception('Ошибка при подключении к Redis: ' . $e->getMessage());
        }

        $this->redis->flushDb();

        $connection = $entityManager->getConnection();

        $platform = $connection->getDatabasePlatform();
        $connection->executeStatement($platform->getTruncateTableSQL('users', true));

        $connection->executeStatement('ALTER SEQUENCE tasks_id_seq RESTART WITH 1');
        $connection->executeStatement('ALTER SEQUENCE users_id_seq RESTART WITH 1');

        $user = new User(
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Павел',
                lastName: 'Крамской',
                middleName: null
            ),
            id: null,
            roles: ['ROLE_USER']
        );

        $passwordHasher = self::getContainer()->get(UserPasswordHasherInterface::class);
        $hashedPassword = $passwordHasher->hashPassword($user, '123456');
        $user->updatePassword($hashedPassword);

        $user->markAsCreated();

        $entityManager->persist($user);
        $entityManager->flush();
    }

    public function testLoginSuccess(): void
    {
        $request = new LoginRequest(
            email: 'test@mail.ru',
            plainPassword: '123456',
            ip: '192.168.1.77',
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        $response = ($this->useCase)($request);

        $this->assertInstanceOf(
            expected: LoginResponse::class,
            actual: $response
        );

        $this->assertNotEmpty($response->accessToken);
        $this->assertNotEmpty($response->refreshToken);

        $tokenParts = explode(
            separator: '.',
            string: $response->accessToken
        );

        $this->assertCount(
            expectedCount: 3,
            haystack: $tokenParts,
            message: 'JWT должен состоять из 3 частей'
        );
    }

    public function testRefreshTokenIsSaved(): void
    {
        $request = new LoginRequest(
            email: 'test@mail.ru',
            plainPassword: '123456',
            ip: '192.168.1.77',
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        $response = ($this->useCase)($request);

        $refreshToken = $response->refreshToken;
        $actual = $this->redis->exists("refresh_token:$refreshToken");

        $this->assertSame(
            expected: 1,
            actual: $actual
        );
    }
    public function testLoginFailsWithWrongEmail(): void
    {
        $ip = '192.168.1.77';
        $wrongEmail = 'tes@mail.ru';

        $request = new LoginRequest(
            email: $wrongEmail,
            plainPassword: '123456',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        $this->expectException(AuthenticationException::class);

        ($this->useCase)($request);
    }

    public function testLoginWithWrongEmailCreatesAttemptInRedis(): void
    {
        $ip = '192.168.1.77';
        $wrongEmail = 'tes@mail.ru';

        $request = new LoginRequest(
            email: $wrongEmail,
            plainPassword: '123456',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        try {
            ($this->useCase)($request);
        } catch (Throwable $e) {
        }

        $isExistsAttempsCount = $this->redis->exists("login_attempts:ip:$ip:user:$wrongEmail");
        $attempsCount = $this->redis->get("login_attempts:ip:$ip:user:$wrongEmail");

        $this->assertSame(
            expected: 1,
            actual: $isExistsAttempsCount
        );

        $this->assertSame(
            expected: "1",
            actual: $attempsCount
        );
    }
    public function testLoginFailsWithWrongPassword(): void
    {
        $ip = '192.168.1.77';
        $email = 'test@mail.ru';

        $request = new LoginRequest(
            email: $email,
            plainPassword: '12345',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        $this->expectException(AuthenticationException::class);

        ($this->useCase)($request);
    }

    public function testLoginWithWrongPasswordCreatesAttemptInRedis(): void
    {
        $ip = '192.168.1.77';
        $wrongEmail = 'test@mail.ru';

        $request = new LoginRequest(
            email: $wrongEmail,
            plainPassword: '12345',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        try {
            ($this->useCase)($request);
        } catch (Throwable $e) {
        }

        $isExistsAttempsCount = $this->redis->exists("login_attempts:ip:$ip:user:$wrongEmail");
        $attempsCount = $this->redis->get("login_attempts:ip:$ip:user:$wrongEmail");

        $this->assertSame(
            expected: 1,
            actual: $isExistsAttempsCount
        );

        $this->assertSame(
            expected: "1",
            actual: $attempsCount
        );
    }

    public function testUserBlockedAfterThreeAttempts(): void
    {
        $ip = '192.168.1.77';
        $email = 'test@mail.ru';

        $request = new LoginRequest(
            email: $email,
            plainPassword: '12345',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        for ($i = 0; $i < 3; $i++) {
            try {
                ($this->useCase)($request);
            } catch (Throwable $e) {
            }
        }

        $request = new LoginRequest(
            email: $email,
            plainPassword: '123456',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        $this->expectException(AuthenticationException::class);

        ($this->useCase)(
            new LoginRequest(
                email: $email,
                plainPassword: '123456',
                ip: $ip,
                userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
            )
        );
    }
    public function testUserBlockedForFifteenMinutes(): void
    {
        $ip = '192.168.1.77';
        $email = 'test@mail.ru';

        $request = new LoginRequest(
            email: $email,
            plainPassword: '12345',
            ip: $ip,
            userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 13.4; rv:118.0) Gecko/20100101 Firefox/118.0'
        );

        for ($i = 0; $i < 3; $i++) {
            try {
                ($this->useCase)($request);
            } catch (Throwable $e) {
            }
        }

        $ttl = $this->redis->ttl("login_attempts:ip:$ip:user:$email");

        $this->assertGreaterThan(0, $ttl);
        $this->assertLessThanOrEqual(900, $ttl); // допустим блокировка 5 минут
    }

    public function testAttemptsCounterHasReset(): void
    {
        $ip = '192.168.1.77';
        $email = 'test@mail.ru';
        $wrongPassword = 'wrong';
        $correctPassword = '123456';

        $wrongRequest = new LoginRequest(
            email: $email,
            plainPassword: $wrongPassword,
            ip: $ip,
            userAgent: 'UA'
        );

        for ($i = 0; $i < 2; $i++) {
            try {
                ($this->useCase)($wrongRequest);
            } catch (Throwable $e) {
            }
        }
        $this->assertSame(
            expected: "2",
            actual: $this->redis->get("login_attempts:ip:$ip:user:$email")
        );

        ($this->useCase)(
            new LoginRequest(
                email: $email,
                plainPassword: $correctPassword,
                ip: $ip,
                userAgent: 'UA'
            )
        );

        $this->assertFalse(
            (bool)$this->redis->exists("login_attempts:ip:$ip:user:$email")
        );
    }
}
