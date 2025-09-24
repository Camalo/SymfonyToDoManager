<?

declare(strict_types=1);

namespace App\Tests\Integration\Application\UseCase;

use App\Application\UseCase\UpdateStatus\UpdateStatusRequest;
use App\Application\UseCase\UpdateStatus\UpdateStatusUseCase;
use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\ValueObject\FullName;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use LogicException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Throwable;

class UpdateStatusUseCaseTest extends KernelTestCase
{

    private $useCase;

    private $user;

    private $redis;

    private $entityManager;

    public function setUp(): void
    {
        self::bootKernel();

        $this->useCase = self::getContainer()->get(UpdateStatusUseCase::class);
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);

        $connection = $this->entityManager->getConnection();

        $platform = $connection->getDatabasePlatform();
        $connection->executeStatement($platform->getTruncateTableSQL('tasks', true));
        $connection->executeStatement($platform->getTruncateTableSQL('users', true));

        $connection->executeStatement('ALTER SEQUENCE tasks_id_seq RESTART WITH 1');
        $connection->executeStatement('ALTER SEQUENCE users_id_seq RESTART WITH 1');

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

        $this->user = new User(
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
        $hashedPassword = $passwordHasher->hashPassword($this->user, '123456');
        $this->user->updatePassword($hashedPassword);

        $this->user->markAsCreated();

        $this->entityManager->persist($this->user);
        $this->entityManager->flush();

        $taskFactory = self::getContainer()->get(TaskFactoryInterface::class);

        $openTask = $taskFactory->create(
            id: null,
            title: 'Opened Task',
            owner: $this->user,
            priorityCode: 'normal'
        );

        $openTask->markAsCreated();

        $this->entityManager->persist($openTask);
        $this->entityManager->flush();
    }

    public function testTaskListUserIsUnauthenticated(): void
    {
        $this->expectException(AccessDeniedException::class);

        ($this->useCase)(new UpdateStatusRequest(
            id: 1,
            statusCode: 'start'
        ));
    }

    public function testTaskCanChangeStatusSuccessfully(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'start'
        );

        ($this->useCase)($request);

        $task = $this->entityManager->find(Task::class, 1);

        $this->assertSame(
            expected: 'inProgress',
            actual: $task->getStatus()
        );

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'complete'
        );

        ($this->useCase)($request);

        $task = $this->entityManager->find(Task::class, 1);

        $this->assertSame(
            expected: 'done',
            actual: $task->getStatus()
        );
    }

    public function testTaskCanBeCanceled(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'cancel'
        );

        ($this->useCase)($request);

        $task = $this->entityManager->find(Task::class, 1);

        $this->assertSame(
            expected: 'canceled',
            actual: $task->getStatus()
        );
    }

    public function testDoneTaskCannotBeCanceled(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'start'
        );

        ($this->useCase)($request);

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'complete'
        );

        ($this->useCase)($request);

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'cancel'
        );

        $this->expectException(LogicException::class);

        ($this->useCase)($request);
    }

    public function testTaskChangeStatusFails(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'wrong'
        );

        $this->expectException(LogicException::class);

        ($this->useCase)($request);
    }

    public function testTaskChangeStatusFails2(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new UpdateStatusRequest(
            id: 1,
            statusCode: 'complete'
        );

        $this->expectException(LogicException::class);

        ($this->useCase)($request);
    }
}
