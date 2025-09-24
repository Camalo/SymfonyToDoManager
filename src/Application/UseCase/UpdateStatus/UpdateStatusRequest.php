<?

declare(strict_types=1);

namespace App\Application\UseCase\UpdateStatus;

class UpdateStatusRequest{
    public function __construct(
        readonly public int $id,
        readonly public string $statusCode
    ){}
}