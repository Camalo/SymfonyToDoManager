<?

declare(strict_types=1);

namespace App\Application\UseCase\DeleteTask;

class DeleteTaskResponse
{
    public function __construct(readonly public string $message) {}
}