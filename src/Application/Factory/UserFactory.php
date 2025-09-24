<?

declare(strict_types=1);

namespace App\Application\Factory;


use App\Domain\Entity\User;
use App\Domain\Factory\UserFactoryInterface;
use App\Domain\ValueObject\FullName;

/**
 * Фабрика для создания сущностей User
 */
class UserFactory implements UserFactoryInterface
{
    /**
     * Создать экземпляр User на основе переданных параметров; 
     * для нового User факт создания указать самостоятельно с помощью markAsCreated
     *
     * @param string $email
     * @param string $firstName
     * @param string $lastName
     * @param integer|null $id
     * @param string|null $middleName
     * @param string|null $password
     * 
     * @return User
     */
    public function create(
        string $email,
        string $firstName,
        string $lastName,
        ?int $id = null,
        ?string $middleName = null,
        ?string $password = null

    ): User {

        $user = new User(
            id: null,
            email: $email,
            name: new FullName(
                firstName: $firstName,
                lastName: $lastName,
                middleName: $middleName
            )
        );

        if ($password !== null) {
            $user->updatePassword($password);
        }

        return $user;
    }
}
