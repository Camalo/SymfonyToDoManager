<?

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\User;
use App\Domain\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

class DoctrineUserRepository implements UserRepositoryInterface
{

    private EntityManagerInterface $em;
    private EntityRepository $repository;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
        $this->repository = $em->getRepository(User::class);
    }

    /**
     * Найти пользователя по id
     * @param int $id
     * @return void
     */
    public function findById(int $id): User
    {
        return $this->repository->find($id);
    }

    /**
     * Найти пользователя по email
     * @param string $email
     * @return ?User
     */
    public function findByEmail(string $email): ?User
    {
        return $this->repository->findOneBy(['email' => $email]);
    }

    /**
     * Найти пользователей - возможно не нужно вообще, но сделано как и для tasks
     * 
     * @param array $filters
     * 
     * @return void
     */
    public function find(array $filters): array
    {
        return [];
    }

    /**
     * Создать или изменить пользователя
     * 
     * @param \App\Domain\Entity\User $user
     * 
     * @return void
     */
    public function save(User $user): void
    {
        $this->em->persist($user);
        $this->em->flush();
    }

    /**
     * Удалить пользователя
     * 
     * @param \App\Domain\Entity\User $user
     * 
     * @return void
     */
    public function delete(User $user): void {}
}
