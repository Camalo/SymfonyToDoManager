<?

declare(strict_types=1);

namespace App\Application\UseCase\CreateTask;

class CreateTaskResponse
{
    public function __construct(readonly public string $message) {}
}
