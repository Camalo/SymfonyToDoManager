<?

declare(strict_types=1);

namespace App\Tests\Integration\Application\UseCase;

use App\Application\UseCase\TaskList\TaskListRequest;
use App\Application\UseCase\TaskList\TaskListUseCase;
use App\Domain\Entity\User;
use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\ValueObject\FullName;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Throwable;

class TaskListUseCaseTest extends KernelTestCase
{

    private $useCase;

    private $user;

    private $redis;

    public function setUp(): void
    {
        self::bootKernel();

        $this->useCase = self::getContainer()->get(TaskListUseCase::class);
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);

        $connection = $entityManager->getConnection();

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

        $entityManager->persist($this->user);
        $entityManager->flush();

        $otherUser = new User(
            email: 'test2@mail.ru',
            name: new FullName(
                firstName: 'Лидия',
                lastName: 'Штейн',
                middleName: null
            ),
            id: null,
            roles: ['ROLE_USER']
        );

        $passwordHasher = self::getContainer()->get(UserPasswordHasherInterface::class);
        $hashedPassword = $passwordHasher->hashPassword($otherUser, '123456');
        $otherUser->updatePassword($hashedPassword);

        $otherUser->markAsCreated();

        $entityManager->persist($otherUser);
        $entityManager->flush();

        $taskFactory = self::getContainer()->get(TaskFactoryInterface::class);

        $task1 = $taskFactory->create(
            id: null,
            title: 'Task 1',
            owner: $this->user,
            priorityCode: 'normal',
            statusCode: 'open'
        );

        $taskFactory->changeCreatedAt(
            task: $task1,
            newDate: new DateTime('2025-08-27')
        );

        $taskFactory->changeUpdatedAt(
            task: $task1,
            newDate: new DateTime('2025-09-09')
        );

        $entityManager->persist($task1);
        $entityManager->flush();

        $task2 = $taskFactory->create(
            id: null,
            title: 'Task 1',
            owner: $otherUser,
            priorityCode: 'normal',
            statusCode: 'open'
        );

        $taskFactory->changeCreatedAt(
            task: $task2,
            newDate: new DateTime('2025-08-29')
        );

        $taskFactory->changeUpdatedAt(
            task: $task2,
            newDate: new DateTime('2025-09-07')
        );

        $entityManager->persist($task2);
        $entityManager->flush();

        $task3 = $taskFactory->create(
            id: null,
            title: 'Task 3',
            owner: $this->user,
            priorityCode: 'normal',
            statusCode: 'open',
            dueDate: '2025-10-10'
        );

        $taskFactory->changeCreatedAt(
            task: $task3,
            newDate: new DateTime('2025-08-30')
        );

        $taskFactory->changeUpdatedAt(
            task: $task3,
            newDate: new DateTime('2025-09-12')
        );

        $task3->updateDueDate(new DateTime('2025-10-10'));
        $task3->markAsCreated();

        $entityManager->persist($task3);
        $entityManager->flush();

        $task4 = $taskFactory->create(
            id: null,
            title: 'Task 2',
            owner: $this->user,
            priorityCode: 'normal',
            statusCode: 'open',
            dueDate: '2025-10-20'
        );

        $taskFactory->changeCreatedAt(
            task: $task4,
            newDate: new DateTime('2025-09-01')
        );

        $taskFactory->changeUpdatedAt(
            task: $task4,
            newDate: new DateTime('2025-09-13')
        );

        $entityManager->persist($task4);
        $entityManager->flush();

        $task5 = $taskFactory->create(
            id: null,
            title: 'Task 5',
            owner: $this->user,
            priorityCode: 'normal',
            statusCode: 'inProgress',
            dueDate: '2025-10-20'
        );

        $taskFactory->changeCreatedAt(
            task: $task5,
            newDate: new DateTime('2025-09-11')
        );

        $taskFactory->changeUpdatedAt(
            task: $task5,
            newDate: new DateTime('2025-09-11')
        );

        $entityManager->persist($task5);
        $entityManager->flush();

        $task6 = $taskFactory->create(
            id: null,
            title: 'Task 6',
            owner: $this->user,
            priorityCode: 'high',
            statusCode: 'inProgress',
            dueDate: '2025-10-11'
        );

        $taskFactory->changeCreatedAt(
            task: $task6,
            newDate: new DateTime('2025-09-10')
        );

        $taskFactory->changeUpdatedAt(
            task: $task6,
            newDate: new DateTime('2025-09-12')
        );

        $entityManager->persist($task6);
        $entityManager->flush();
    }

    public function testTaskListUserIsUnauthenticated(): void
    {
        $this->expectException(AccessDeniedException::class);

        ($this->useCase)(new TaskListRequest());
    }

    public function testDefaultPaginationIsApplied(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest();
        $response = ($this->useCase)($request);

        $this->assertSame(
            expected: 5,
            actual: count($response->items)
        );

        $this->assertSame(
            expected: 5,
            actual: $response->total
        );

        $this->assertSame(
            expected: 1,
            actual: $response->page
        );

        $this->assertSame(
            expected: 12,
            actual: $response->perPage
        );

        $this->assertSame(
            expected: 1,
            actual: $response->pagesTotal
        );
    }

    public function testCustomPerPageLimitIsApplied(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            page: 1,
            perPage: 4
        );

        $response = ($this->useCase)($request);

        $this->assertSame(
            expected: 4,
            actual: count($response->items)
        );

        $this->assertSame(
            expected: 5,
            actual: $response->total
        );

        $this->assertSame(
            expected: 1,
            actual: $response->page
        );

        $this->assertSame(
            expected: 4,
            actual: $response->perPage
        );

        $this->assertSame(
            expected: 2,
            actual: $response->pagesTotal
        );
    }

    public function testSecondPageReturnsRemainingItems(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            page: 2,
            perPage: 4
        );

        $response = ($this->useCase)($request);

        $this->assertSame(
            expected: 1,
            actual: count($response->items)
        );

        $this->assertSame(
            expected: 5,
            actual: $response->total
        );

        $this->assertSame(
            expected: 2,
            actual: $response->page
        );

        $this->assertSame(
            expected: 4,
            actual: $response->perPage
        );

        $this->assertSame(
            expected: 2,
            actual: $response->pagesTotal
        );
    }

    public function testPageOutOfRangeReturnsEmptyList(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            page: 4,
            perPage: 2
        );

        $response = ($this->useCase)($request);

        $this->assertSame(
            expected: 0,
            actual: count($response->items)
        );

        $this->assertSame(
            expected: 5,
            actual: $response->total
        );

        $this->assertSame(
            expected: 4,
            actual: $response->page
        );

        $this->assertSame(
            expected: 2,
            actual: $response->perPage
        );

        $this->assertSame(
            expected: 3,
            actual: $response->pagesTotal
        );
    }

    public function testTasksAreSortedByCreatedAtDesc(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            sort: 'desc',
            sortBy: 'createdAt'
        );

        $response = ($this->useCase)($request);

        $ids = [];

        foreach ($response->items as $item) {
            $ids[] = $item->id;
        }

        $this->assertEquals(
            expected: [3, 5, 6, 4, 1],
            actual: $ids
        );
    }

    public function testTasksAreSortedByUpdatedAtAsc(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            sort: 'asc',
            sortBy: 'updatedAt'
        );

        $response = ($this->useCase)($request);

        $ids = [];

        foreach ($response->items as $item) {
            $ids[] = $item->id;
        }

        $this->assertEquals(
            expected: [1, 5, 6, 4, 3],
            actual: $ids
        );
    }

    public function testTasksAreSortedByTitleAsc(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            sort: 'asc',
            sortBy: 'title'
        );

        $response = ($this->useCase)($request);

        $ids = [];

        foreach ($response->items as $item) {
            $ids[] = $item->id;
        }

        $this->assertEquals(
            expected: [1, 4, 3, 5, 6],
            actual: $ids
        );
    }

    public function testTasksAreSortedByDueDateDesc(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            sort: 'desc',
            sortBy: 'dueDate'
        );

        $response = ($this->useCase)($request);

        $ids = [];

        foreach ($response->items as $item) {
            $ids[] = $item->id;
        }

        $this->assertEquals(
            expected: [1, 4, 5, 6, 3],
            actual: $ids
        );
    }

    public function testTaskListFiltersByStatus(): void
    {
        $tokenStorage = self::getContainer()->get(TokenStorageInterface::class);
        $tokenStorage->setToken(new UsernamePasswordToken($this->user, 'main', $this->user->getRoles()));

        $request = new TaskListRequest(
            statusCode: 'inProgress'
        );

        $response = ($this->useCase)($request);

        $this->assertSame(
            expected: 2,
            actual: count($response->items)
        );

        foreach ($response->items as $item) {
            $this->assertSame(
                expected: 'inProgress',
                actual: $item->status
            );
        }
    }
}
