<?

namespace App\Application\UseCase\UpdateTask;

class UpdateTaskRequest
{
    public function __construct(
        readonly public int $id,
        readonly public string $title,
        readonly public ?string $description,
        readonly public ?string $dueDate,
        readonly public ?string $priorityCode
    ) {}
}
