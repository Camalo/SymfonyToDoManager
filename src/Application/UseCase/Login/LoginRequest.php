<?

declare(strict_types=1);

namespace App\Application\UseCase\Login;

class LoginRequest
{
    public function __construct(
        readonly public string $email,
        readonly public string $plainPassword,
        readonly public string $ip,
        readonly public string $userAgent
    ) {}
}
