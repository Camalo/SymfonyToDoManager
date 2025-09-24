<?

declare(strict_types=1);

namespace App\Domain\Factory;

use App\Domain\Entity\User;

/**
 * Фабрика для создания сущностей User
 */
interface UserFactoryInterface
{
    /**
     * Конструктор
     *
     * @param string $email Электронная почта (уникальный идентификатор пользователя)
     * @param string $firstName Имя пользователя
     * @param string $lastName Фамилия пользователя
     * @param integer|null $id Идентификатор пользователя (уникальный числовой идентификатор пользователя)
     * @param string|null $middleName Отчество пользователя
     * @param string|null $password Хэш пароля
     * @return User
     */
    public function create(
        string $email,
        string $firstName,
        string $lastName,
        ?int $id = null,
        ?string $middleName = null,
        ?string $password = null
    ): User;
}
