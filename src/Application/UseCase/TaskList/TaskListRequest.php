<?

declare(strict_types=1);

namespace App\Application\UseCase\TaskList;

class TaskListRequest
{
    public function __construct(
        readonly public ?int $page = 1,
        readonly public ?int $perPage = 12,
        readonly public ?string $sortBy = 'createdAt',
        readonly public ?string $sort = 'DESC',
        readonly public ?string $statusCode = null,
    ) {}
}
