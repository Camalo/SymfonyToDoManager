<?

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\User;

interface TokenGeneratorServiceInterface
{
    /** @return array{access_token:string, refresh_token:string, expires_in:int} */
    public function refreshForUser(User $user, string $refreshToken): array;

    /** @return array{access_token:string, refresh_token:string, expires_in:int} */
    public function generateForUser(User $user): array;

    public function deleteRefreshToken(string $refreshToken): void;
}
