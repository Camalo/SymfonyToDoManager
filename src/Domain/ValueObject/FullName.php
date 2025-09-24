<?

declare(strict_types=1);

namespace App\Domain\ValueObject;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
final class FullName
{
    #[ORM\Column(type: 'string', length: 100)]
    private string $firstName;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $middleName;

    #[ORM\Column(type: 'string', length: 100)]
    private string $lastName;

    public function __construct(
        string $firstName,
        string $lastName,
        ?string $middleName = null,
    ) {
        $this->assertFirstName($firstName);
        $this->assertLastName($lastName);

        if ($middleName !== null) {
            $this->assertMiddleName($middleName);
        }

        $this->firstName = $firstName;
        $this->middleName = $middleName;
        $this->lastName = $lastName;
    }

    /**
     * Получить имя пользователя
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }

    /**
     * Получить отчество пользователя
     *
     * @return string|null
     */
    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    /**
     * Получить фамилию пользователя
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }

    /**
     * Получить полное имя пользователя (Фамилия + имя + отчество)
     *
     * @return string
     */
    public function getFullName(): string
    {
        return $this->lastName . ' ' . $this->firstName . ($this->middleName ? ' ' . $this->middleName : '');
    }

    private function assertFirstName(string $name): void
    {
        if (
            $name !== trim($name)
            || mb_strlen($name) < 1
            || mb_strlen($name) > 100
        ) {
            throw new \InvalidArgumentException('First name (Имя) required');
        }
        // можно добавить проверку по шаблону / длине
    }

    private function assertMiddleName(string $name): void
    {
        // отчество опционально, но если передано — проверим формат/длину
        if (
            $name !== trim($name)
            || mb_strlen($name) < 1
            || mb_strlen($name) > 100
        ) {
            throw new \InvalidArgumentException('If provided, middle name (Отчество) must not be empty');
        }
    }

    private function assertLastName(string $name): void
    {
        if (
            $name !== trim($name)
            || mb_strlen($name) < 1
            || mb_strlen($name) > 100
        ) {
            throw new \InvalidArgumentException('Last name (Фамилия) required');
        }
    }
}
