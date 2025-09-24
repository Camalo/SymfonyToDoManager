<?

declare(strict_types=1);

namespace App\Infrastructure\Service;

use App\Application\Repository\CacheTaskRepositotyInterface;
use App\Application\Service\TaskServiceInterface;
use App\Application\UseCase\GetDetail\GetDetailResponse;
use App\Application\UseCase\TaskList\TaskListResponse;
use App\Domain\Entity\Task;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(decorates: TaskService::class)]
class CachedTaskService implements TaskServiceInterface
{
    private const TTL = 10800;

    public function __construct(
        private TaskServiceInterface $inner, // декорируемый репозиторий
        private CacheTaskRepositotyInterface $cache
    ) {}

    public function getTaskList(
        array $filters,
        int $page,
        int $perPage,
        string $sortBy,
        string $sort
    ): TaskListResponse {
        // если есть в кеше - возвращаем из кеша
        $key =  md5(serialize([
            'page' => $page,
            'perPage' => $perPage,
            'sortBy' => $sortBy,
            'sort' => $sort,
            'status' => $filters['status'] ?? null,
            'owner' => $filters['owner'] ?? null,
        ]));

        if (!$response = $this->cache->find($key)) {

            // если нет
            $response = $this->inner->getTaskList(
                $filters,
                $page,
                $perPage,
                $sortBy,
                $sort
            );

            // кешируем
            $value = json_encode($response);
            $this->cache->save($key, $value);
        } else{
            $response = TaskListResponse::fromJson($response);
        }

        // возвращаем
        return $response;
    }

    public function getTaskDetail(int $id): GetDetailResponse
    {
        // если есть в кеше - возвращаем из кеша
        $key = md5((string)$id);
        if (!$response = $this->cache->findById($key)) {
            // если нет
            $response = $this->inner->getTaskDetail($id);
            // кешируем 
            $value = json_encode($response);
            $this->cache->save($key, $value);
        } else{
            $response = GetDetailResponse::fromJson($response);
        }

        // возвращаем
        return $response;
    }

    public function createTask(Task $task): void
    {
        $this->inner->createTask($task);

        // кешируем task как response
        $key = md5((string)$task->getId());
        $value = json_encode(GetDetailResponse::fromEntity($task));
        $this->cache->save($key, $value, self::TTL);
    }

    public function updateTask(Task $task): void
    {
        $this->inner->updateTask($task);

        // кешируем task как response
        $key = md5((string)$task->getId());
        $value = json_encode(GetDetailResponse::fromEntity($task));
        $this->cache->save($key, $value, self::TTL);
    }
    public function deleteTask(Task $task): void
    {
        $key = md5((string)$task->getId());
        // удалить из кэша
        $this->cache->delete($key);

        $this->inner->deleteTask($task);
    }
}
