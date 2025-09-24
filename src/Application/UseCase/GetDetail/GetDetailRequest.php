<?

declare(strict_types=1);

namespace App\Application\UseCase\GetDetail;

class GetDetailRequest
{
    public function __construct(readonly public int $id) {}
}
