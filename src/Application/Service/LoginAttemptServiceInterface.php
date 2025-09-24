<?

declare(strict_types=1);

namespace App\Application\Service;

interface LoginAttemptServiceInterface{
    /**
     * проверяет, можно ли пользователю выполнить очередную попытку входа.
     * 
     */
    public function loginIsAllowed($login, $ip): bool;

    public function registerFailure($login, $ip): void;
    
    public function registerSuccess($login, $ip): void;
    
}