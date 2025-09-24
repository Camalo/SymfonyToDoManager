<?

declare(strict_types=1);

namespace App\Application\UseCase\RegisterUser;

class RegisterUserResponse
{
    public function __construct(readonly public string $message) {}
}
