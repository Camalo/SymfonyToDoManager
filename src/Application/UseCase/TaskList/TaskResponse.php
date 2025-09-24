<?

declare(strict_types=1);

namespace App\Application\UseCase\TaskList;

use App\Domain\Entity\Task;

class TaskResponse
{
    public function __construct(
        readonly public int $id,
        readonly public string $title,
        readonly public ?string $dueDate,
        readonly public string $status,
        readonly public string $priority,
        readonly public ?int $ownerId,
        readonly public string $ownerName
    ) {}

    public static function fromEntity(Task $task): self
    {
        return new self(
            id: $task->getId(),
            title: $task->getTitle(),
            dueDate: $task->getDueDate()?->format('Y-m-d'),
            status: $task->getStatus(),
            priority: $task->getPriority()->getLabel(),
            ownerId: $task->getOwner()->getId(),
            ownerName: $task->getOwner()->getName()->getFullName(),
        );
    }
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'dueDate' => $this->dueDate,
            'status' => $this->status,
            'priority' => $this->priority,
        ];
    }

    public static function fromJson($json): self
    {
        $data = json_decode(
            $json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return self::fromArray(json_decode($json, true, 512, JSON_THROW_ON_ERROR));
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'],
            dueDate: $data['dueDate'],
            status: $data['status'],
            priority: $data['priority'],
            ownerId: null,
            ownerName: ''
        );
    }
}
