<?

declare(strict_types=1);

namespace App\Application\UseCase\TaskList;

class TaskListResponse
{
    /**
     * @param TaskResponse[] $items
     */
    public function __construct(
        readonly public array $items,
        readonly public int $total,
        readonly public int $page,
        readonly public int $perPage,
        readonly public int $pagesTotal
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'items' => array_map(fn(TaskResponse $task) => $task->jsonSerialize(), $this->items),
            'total' => $this->total,
            'page' => $this->page,
            'perPage' => $this->perPage,
            'pagesTotal' => $this->pagesTotal,
        ];
    }

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        return new self(
            items: array_map(fn(array $task) => TaskResponse::fromArray($task), $data['items']),
            total: $data['total'],
            page: $data['page'],
            perPage: $data['perPage'],
            pagesTotal: $data['pagesTotal']
        );
    }
}
