<?

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\TaskPriority;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use DomainException;
use InvalidArgumentException;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class Task
 *
 * Представляет задачу пользователя с заголовком, описанием, сроком выполнения,
 * приоритетом, владельцем и статусом.
 */
#[ORM\Entity]
#[ORM\Table(name: 'tasks')]
#[ORM\HasLifecycleCallbacks]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "IDENTITY")]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?DateTime $dueDate = null;

    #[ORM\Column(type: 'string', length: 32)]
    private string $status;

    #[ORM\Column(type: 'smallint')]
    private int $priority;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private User $owner;

    #[ORM\Column(type: 'datetime')]
    private DateTime $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?DateTime $updatedAt;

    // TODO::А нужно ли
    private array $statusToTransitionMap = [
        'inProgress' => 'start',
        'done'       => 'complete',
        'canceled'   => 'cancel',
    ];

    /**
     * Task constructor.
     *
     * @param string $title Заголовок задачи (1–255 символов)
     * @param User $owner Владелец задачи
     * @param TaskPriority|null $priority Приоритет задачи; допустимые значения: low, normal, high.
     * @param int|null $id Идентификатор задачи; для новой задачи - null
     *
     * @throws InvalidArgumentException если заголовок некорректен
     */
    public function __construct(
        string $title,
        User $owner,
        TaskPriority $priority,
        ?int $id
    ) {
        $this->id = $id;
        $this->updateTitle($title);
        $this->owner = $owner;
        $this->updatePriority($priority);

        // TODO:: Рекомендуемый способ — подписаться на onFlush, пройти по scheduledEntityUpdates/scheduledEntityInsertions, 
        // поставить таймстемпы и вызвать recomputeSingleEntityChangeSet. Это даёт гарантию, что изменения попадут в БД.
        // То есть написать свой TimestampableSubscriber implements EventSubscriber
    }

    /**
     * Получить ID задачи.
     * 
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Получить заголовок задачи.
     * 
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Установить или обновить заголовок задачи.
     * 
     * @param string $title
     * 
     * @throws InvalidArgumentException если заголовок пустой или слишком длинный
     * 
     * @return void
     */
    public function updateTitle(string $title): self
    {
        $title = trim($title);
        if (
            mb_strlen($title) < 1
            || mb_strlen($title) > 255
        ) {
            throw new InvalidArgumentException('Заголовок не должен быть пустым и должен иметь длину не более 255 символов.');
        }

        $this->title = $title;

        return $this;
    }

    /**
     * Получить описание задачи
     * 
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Установить или обновить описание задачи
     * 
     * @param string $description
     * 
     * @throws InvalidArgumentException если заголовок пустой или слишком длинный
     * 
     * @return void
     */
    public function updateDescription(string $description): self
    {
        $description = trim($description);

        if (mb_strlen($description) > 2000) {
            throw new InvalidArgumentException('Описание не должно быть пустым и должен иметь длину не более 2000 символов.');
        }

        $this->description = $description;

        return $this;
    }

    /**
     * Получить дату выполнения задачи.
     * 
     * @return DateTime|null
     */
    public function getDueDate(): ?DateTime
    {
        return $this->dueDate;
    }

    /**
     * Установить или обновить дату выполнения задачи.
     * 
     * @param DateTime|null $dueDate
     * @return void
     */
    public function updateDueDate(?DateTime $dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    /**
     * Получить статус задачи
     * 
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * Установить или обновить статус задачи
     * 
     * @param string $status
     * @return void
     */
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    /**
     * Получить приоритет задачи
     * 
     * @return TaskPriority
     */
    public function getPriority(): TaskPriority
    {
        return TaskPriority::fromInt($this->priority);
    }

    /**
     * Установить или обновить приоритет задачи
     * 
     * @param \App\Domain\ValueObject\TaskPriority|null $priority
     * 
     * @return void
     */
    public function updatePriority(?TaskPriority $priority): self
    {
        if ($priority === null) {
            $this->priority = TaskPriority::fromKey('normal')->getValue();
        } else {
            $this->priority = $priority->getValue();
        }

        return $this;
    }

    /**
     * Получить владельца задачи
     * 
     * @return User
     */
    public function getOwner(): User
    {
        return $this->owner;
    }

    /**
     * Получить дату создания задачи
     * 
     * @return DateTime
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    /**
     * Пометить задачу как созданную; устанавливаются дата создания задачи, дата редактирования задачи и статус
     */
    public function markAsCreated()
    {
        $this->createdAt = new DateTime('now', new \DateTimeZone('UTC'));
        $this->markAsUpdated();
        $this->status = 'open';
    }

    /**
     * Получить дату редактирования задачи
     * 
     * @return DateTime|null
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * Пометить задачу как отредактированную; устанавливается дата редактирования задачи.
     * 
     * @return void
     */
    public function markAsUpdated(): void
    {
        $this->updatedAt = new DateTime('now', new \DateTimeZone('UTC'));
    }
}
