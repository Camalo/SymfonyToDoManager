<?

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Domain\ValueObject\FullName;
use DateTime;
use InvalidArgumentException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Ignore;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class User
 *
 * Представляет пользователя системы. 
 * - UserInterface для идентификации в системе
 * - PasswordAuthenticatedUserInterface для проверки пароля
 */
#[ORM\Entity]
#[ORM\Table(name: 'users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "IDENTITY")]
    #[ORM\Column(type: 'integer')]
    private ?int $id;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    private string $email;

    #[ORM\Column(type: 'string', length: 255)]
    #[Ignore]
    private string $password;

    #[ORM\Embedded(class: FullName::class)]
    private FullName $name;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column(type: 'datetime')]
    private DateTime $createdAt;

    private const ALLOWED_ROLES = ['ROLE_USER', 'ROLE_ADMIN'];

    /**
     * User constructor.
     *
     * @param string $email Электронная почта (уникальный идентификатор пользователя)
     * @param FullName $name Полное имя пользователя
     * @param int|null $id Идентификатор пользователя (уникальный числовой идентификатор пользователя)
     * @param array $roles Роли пользователя
     *
     * @throws InvalidArgumentException если email некорректен или пустое имя
     */
    public function __construct(
        string $email,
        FullName $name,
        ?int $id = null,
        array $roles = []
    ) {
        $this->id = $id;
        $this->updateEmail($email);
        $this->name = $name;
        $this->updateRoles($roles);
    }

    /**
     * Получить идентификатор пользователя
     * 
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Получить email пользователя
     * 
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Установить или обновить email пользователя
     * 
     * @param string @email
     * 
     * @throws InvalidArgumentException если email не соответствует формату или имеет несуществующий домен
     */
    public function updateEmail(string $email): void
    {
        $email = strtolower(trim($email));

        if (!filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )) {
            throw new InvalidArgumentException('Invalid value "email": value must be an correct email');
        }

        $domain =
            substr(
                strrchr(
                    $email,
                    "@"
                ),
                1
            );

        if (!getmxrr(
            $domain,
            $mxhosts
        )) {
            throw new InvalidArgumentException('Invalid value "email": value must have an correct domain');
        }

        $this->email = $email;
    }

    /**
     * Получить хэш пароля пользователя
     * 
     * @return string
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Установить или обновить пароль пользователя
     * 
     * @param string $passwordHash
     * 
     * @throws InvalidArgumentException если пароль не является хэшем
     */
    public function updatePassword(string $passwordHash): void
    {
        if (!str_starts_with($passwordHash, '$2y$')) {
            throw new InvalidArgumentException('Password must be a bcrypt hash');
        }
        $this->password = $passwordHash;
    }

    /**
     * Получить имя пользователя
     * 
     * @return App\Domain\ValueObject\FullName
     */
    public function getName(): FullName
    {
        return $this->name;
    }

    /**
     * Установить или обновить роли пользователя
     * 
     * @param array
     */
    public function updateRoles(array $roles): void
    {
        if ($roles === []) {
            $this->roles = ['ROLE_USER'];
        } else if (in_array(
            needle: current($roles),
            haystack: self::ALLOWED_ROLES
        )) {
            $this->roles = $roles;
        } else {
            throw new InvalidArgumentException('Invalid role');
        }
    }

    /**
     * Получить роли пользователей
     * 
     * @return array
     */
    public function getRoles(): array
    {
        return $this->roles;
    }

    /**
     * Получить дату создания пользователя
     * 
     * @return DateTime
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    /**
     * Пометить пользователя как созданного; устанавливаются дата создания задачи
     */
    public function markAsCreated(): void
    {
        $this->createdAt = new DateTime('now', new \DateTimeZone('UTC'));
    }

    /**
     * Получить email как идентификатор
     * 
     * @return string
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function eraseCredentials(): void {}
}
