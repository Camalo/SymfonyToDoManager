<?

declare(strict_types=1);

namespace App\Application\UseCase\UpdateStatus;

class UpdateStatusResponse{
    public function __construct(readonly public string $message) {}
}