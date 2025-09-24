<?

declare(strict_types=1);

namespace App\Application\UseCase\DeleteTask;

class DeleteTaskRequest
{
    public function __construct(readonly public int $id) {}
}
