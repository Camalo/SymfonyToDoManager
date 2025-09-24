<?

declare(strict_types=1);

namespace App\Application\UseCase\CreateTask;

class CreateTaskRequest{
    public function __construct(
        readonly public string $title,
        readonly public ?string $description,
        readonly public ?string $dueDate,
        readonly public ?string $priorityCode
    ){
    }
}