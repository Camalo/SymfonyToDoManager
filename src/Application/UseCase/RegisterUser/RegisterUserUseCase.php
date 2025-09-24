<?

declare(strict_types=1);

namespace App\Application\UseCase\RegisterUser;

use App\Domain\Factory\UserFactoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegisterUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $repository,
        private UserFactoryInterface $factory,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function __invoke(RegisterUserRequest $request): RegisterUserResponse
    {
        if ($this->repository->findByEmail($request->email)) {
            throw new \LogicException('User with this email already exists');
        }

        $user = $this->factory->create(
            id: null,
            email: $request->email,
            firstName: $request->firstName,
            middleName: $request->middleName,
            lastName: $request->lastName
        );

        $hashed = $this->passwordHasher->hashPassword($user, $request->plainPassword);

        $user->updatePassword($hashed);
        $user->markAsCreated();

        $this->repository->save($user);

        return new RegisterUserResponse('Регистрация успешна');
    }
}
