<?

declare(strict_types=1);

namespace App\Application\UseCase\Login;

class LoginResponse
{
    public function __construct(
        readonly public string $accessToken,
        readonly public string $refreshToken
    ) {}

    // readonly public int $expiresIn
}
