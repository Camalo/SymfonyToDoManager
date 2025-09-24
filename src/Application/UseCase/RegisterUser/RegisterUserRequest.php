<?

declare(strict_types=1);

namespace App\Application\UseCase\RegisterUser;

class RegisterUserRequest
{
    public function __construct(
        readonly public string $email,
        readonly public string $plainPassword,
        readonly public string $firstName,
        readonly public ?string $middleName,
        readonly public string $lastName
    ) {}
}
