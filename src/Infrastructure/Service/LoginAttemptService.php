<?

declare(strict_types=1);

namespace App\Infrastructure\Service;

use App\Application\Repository\LoginAttempsRepositoryInterface;
use App\Application\Service\LoginAttemptServiceInterface;

class LoginAttemptService implements LoginAttemptServiceInterface
{
    //контролирует число попыток и временные баны. Можно реализовать на Redis.
    // Используем Redis Repository
    private const MAX = 3;
    private const TTL = 900;

    public function __construct(private LoginAttempsRepositoryInterface $repository) {}
    /**
     * проверяет, можно ли пользователю выполнить очередную попытку входа.
     * 
     * @param mixed $email
     * @param mixed $ip
     * @return void
     */
    public function loginIsAllowed($login, $ip): bool
    {
        $login = trim(strtolower($login));
        $key = "login_attempts:ip:$ip:user:$login";
        $attemptsCount = 0;
        
        if ($this->repository->exists($key)) {
            $attemptsCount = $this->repository->get($key);
        }

        return intval($attemptsCount) < self::MAX;
    }

    public function registerFailure($login, $ip): void
    {
        $login = trim(strtolower($login));
        $this->repository->increment("login_attempts:ip:$ip:user:$login", self::TTL);
    }

    public function registerSuccess($login, $ip): void
    {
        $login = trim(strtolower($login));
        $this->repository->deleteByKey("login_attempts:ip:$ip:user:$login");
    }
}
