<?

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Task;
use App\Domain\Repository\TaskRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;


class DoctrineTaskRepository implements TaskRepositoryInterface
{
    private EntityManagerInterface $em;
    private EntityRepository $repository;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
        $this->repository = $em->getRepository(Task::class);
    }

    /**
     * Найти задачу по id
     * @param int $id
     * @return Task|null
     */
    public function findById(int $id): ?Task
    {
        // Выбросить исключение если не найден?
        return $this->repository->find($id);
    }

    /**
     * Возвращает список задач с пагинацией и базовыми фильтрами.
     * 
     * @param array $filters  e.g. ['status' => TaskStatus::OPEN->value, 'ownerId' => 5]
     * @param int $page
     * @param int $perPage
     * 
     * @return Task[]
     */
    public function find(
        array $filters,
        int $page,
        int $perPage,
        string $sortBy,
        string $sort
    ): array {

        $tasksBuilder = $this->repository->createQueryBuilder('t');

        $tasksBuilder
            ->andWhere('t.owner = :ownerId')
            ->setParameter('ownerId', $filters['owner']);

        if (isset($filters['status'])) {
            $tasksBuilder->andWhere('t.status = :status')
                ->setParameter('status', $filters['status']);
        }

        $tasks = $tasksBuilder
            ->orderBy("t.$sortBy", $sort)
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();

        return $tasks;
    }

    /**
     * Создать или изменить задачу
     * 
     * @param \App\Domain\Entity\Task $task
     * 
     * @return void
     */
    public function save(Task $task): void
    {
        $this->em->persist($task);
        $this->em->flush();
    }

    /**
     * Удалить задачу
     * 
     * @param \App\Domain\Entity\Task $task
     * 
     * @return void
     */
    public function delete(Task $task): void
    {
        $this->em->remove($task);
        $this->em->flush();
    }

    /**
     * Посчитать общее количество элементов
     * 
     * @return int
     */
    public function count(array $filters): int
    {
        $countBuilder = $this->repository->createQueryBuilder('t');

        $countBuilder
            ->andWhere('t.owner = :ownerId')
            ->setParameter('ownerId', $filters['owner']);

        if (isset($filters['statusCode'])) {
            $countBuilder->andWhere('t.status = :status')
                ->setParameter('status', $filters['status']);
        }

        $total = $countBuilder
            ->select('COUNT(t.id)')
            ->getQuery()
            ->getSingleScalarResult();

        return (int)$total;
    }
}
