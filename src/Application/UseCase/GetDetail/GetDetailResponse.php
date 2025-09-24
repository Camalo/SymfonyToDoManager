<?

declare(strict_types=1);

namespace App\Application\UseCase\GetDetail;

use App\Domain\Entity\Task;
use DateTimeInterface;

class GetDetailResponse
{
    public function __construct(
        readonly public int $id,
        readonly public string $title,
        readonly public ?string $description,
        readonly public ?string $dueDate,
        readonly public string $status,
        readonly public string $priority,
        readonly public ?int $ownerId,
        readonly public string $ownerName,
        readonly public string $createdAt,
        readonly public ?string $updatedAt
    ) {}

    public static function fromEntity(Task $task): self
    {
        return new self(
            id: $task->getId(),
            title: $task->getTitle(),
            description: $task->getDescription(),
            dueDate: $task->getDueDate()?->format('Y-m-d'),
            status: $task->getStatus(),
            priority: $task->getPriority()->getLabel(),
            ownerId: $task->getOwner()->getId(),
            ownerName: $task->getOwner()->getName()->getFullName(),
            createdAt: $task->getCreatedAt()->format(DateTimeInterface::ATOM),
            updatedAt: $task->getUpdatedAt()?->format(DateTimeInterface::ATOM)

        );
    }
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'dueDate' => $this->dueDate,
            'status' => $this->status,
            'priority' => $this->priority,
            'ownerId' => $this->ownerId,
            'ownerName' => $this->ownerName,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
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


        return new self(
            id: $data['id'],
            title: $data['title'],
            description: $data['description'],
            dueDate: $data['dueDate'],
            status: $data['status'],
            priority: $data['priority'],
            ownerId: $data['ownerId'],
            ownerName: $data['ownerName'],
            createdAt: $data['createdAt'],
            updatedAt: $data['updatedAt']
        );
    }
}
