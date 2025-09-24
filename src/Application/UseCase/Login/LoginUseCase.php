<?

declare(strict_types=1);

namespace App\Application\UseCase\Login;

use App\Application\Service\LoginAttemptServiceInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Application\Service\TokenGeneratorServiceInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;

class LoginUseCase
{
    public function __construct(
        private UserRepositoryInterface $usersRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private TokenGeneratorServiceInterface $tokenGenerator,
        private LoginAttemptServiceInterface $loginAttemptService
    ) {}

    public function __invoke(LoginRequest $request): LoginResponse
    {
        if (!$this->loginAttemptService->loginIsAllowed(
            login: $request->email,
            ip: $request->ip
        )) {
            throw new AuthenticationException('Login attempts ended');
        }

        if (!$user = $this->usersRepository->findByEmail($request->email)) {
            $this->loginAttemptService->registerFailure(
                $request->email,
                $request->ip
            );

            throw new AuthenticationException('User not found');
        }

        if (!$this->passwordHasher->isPasswordValid(
            user: $user,
            plainPassword: $request->plainPassword
        )) {
            $this->loginAttemptService->registerFailure(
                $request->email,
                $request->ip
            );

            throw new AuthenticationException('Login and/or password are incorrect');
        }

        $this->loginAttemptService->registerSuccess(
            login: $request->email,
            ip: $request->ip
        );

        // TODO:: refreshToken хранить лучше как httpOnly secure cookie
        $tokens = $this->tokenGenerator->generateForUser($user);

        return new LoginResponse(
            accessToken: $tokens['access_token'],
            refreshToken: $tokens['refresh_token']
        );
    }
}
