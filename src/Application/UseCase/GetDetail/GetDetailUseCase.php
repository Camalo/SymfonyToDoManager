<?

declare(strict_types=1);

namespace App\Application\UseCase\GetDetail;

use App\Application\Service\TaskServiceInterface;
use App\Domain\Factory\TaskFactoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Bundle\SecurityBundle\Security;

class GetDetailUseCase
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private TaskServiceInterface $service,
        private TaskFactoryInterface $factory,
        private Security $security
    ) {}

    public function __invoke(GetDetailRequest $request): GetDetailResponse
    {
        $user = $this->security->getUser();

        if (!$user) {
            throw new AccessDeniedException('Unauthenticated');
        }

        return $this->service->getTaskDetail($request->id);
    }
}
