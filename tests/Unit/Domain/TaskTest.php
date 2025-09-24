<?

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\ValueObject\FullName;
use App\Domain\ValueObject\TaskPriority;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{

    public function testTask(): void
    {
        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Алсу',
                lastName: 'Камалова',
                middleName: null
            ),
            roles: ['ROLE_USER']
        );

        $task = new Task(
            id: null,
            title: 'Задача тестовая',
            owner: $user,
            priority: TaskPriority::fromKey('normal')
        );

        $task->markAsCreated();

        $this->assertSame(
            expected: null,
            actual: $task->getId()
        );

        $this->assertSame(
            expected: 'Задача тестовая',
            actual: $task->getTitle()
        );

        $this->assertSame(
            expected: null,
            actual: $task->getDescription()
        );

        $this->assertSame(
            expected: null,
            actual: $task->getDueDate()
        );

        $this->assertEquals(
            expected: 'open',
            actual: $task->getStatus()
        );

        $this->assertEquals(
            expected: TaskPriority::fromKey('normal'),
            actual: $task->getPriority()
        );

        $this->assertSame(
            expected: $user,
            actual: $task->getOwner()
        );

        $this->assertInstanceOf(
            expected: 'DateTime',
            actual: $task->getCreatedAt()
        );

        $this->assertInstanceOf(
            expected: 'DateTime',
            actual: $task->getUpdatedAt()
        );
    }

    public function testTaskTitleExceedMaxLength(): void
    {
        $longTitle = "Приступая к описанию недавних и столь странных событий, происшедших в нашем, 
        доселе ничем не отличавшемся городе, я принужден, по неумению моему, начать несколько издалека, 
        а именно некоторыми биографическими подробностями о талантливом и многочтимом Степане Трофимовиче Верховенском.";

        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Алсу',
                lastName: 'Камалова',
                middleName: null
            ),
            roles: ['ROLE_USER']
        );

        $this->expectException(\InvalidArgumentException::class);

        new Task(
            id: null,
            title: $longTitle,
            owner: $user,
            priority: TaskPriority::fromKey('low')
        );
    }

    public function testTitleCannotBeEmpty(): void
    {
        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Алсу',
                lastName: 'Камалова',
                middleName: null
            ),
            roles: ['ROLE_USER']
        );

        $this->expectException(\InvalidArgumentException::class);

        new Task(
            id: null,
            title: '',
            owner: $user,
            priority: TaskPriority::fromKey('low')
        );
    }

    public function testTaskDescriptionCanBeEmpty(): void
    {
        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Алсу',
                lastName: 'Камалова',
                middleName: null
            ),
            roles: ['ROLE_USER']
        );

        $task = new Task(
            id: null,
            title: 'Задача тестовая',
            owner: $user,
            priority: TaskPriority::fromKey('normal')
        );

        $task->updateDescription('');

        $this->assertSame(expected: '', actual: $task->getDescription());
    }

    public function testTaskDescriptionExceedMaxLength(): void
    {
        $longDescription = "
        Приступая к описанию недавних и столь странных событий, происшедших в нашем, доселе ничем не отличавшемся городе, 
        я принужден, по неумению моему, начать несколько издалека, а именно некоторыми биографическими подробностями о талантливом 
        и многочтимом Степане Трофимовиче Верховенском. Пусть эти подробности послужат лишь введением к предлагаемой хронике, 
        а самая история, которую я намерен описывать, еще впереди.

        Скажу прямо: Степан Трофимович постоянно играл между нами некоторую особую и, так сказать, гражданскую роль и любил эту роль 
        до страсти, – так даже, что, мне кажется, без нее и прожить не мог. Не то чтоб уж я его приравнивал к актеру на театре: 
        сохрани боже, тем более что сам его уважаю. Тут всё могло быть делом привычки, или, лучше сказать, беспрерывной
        и благородной склонности, с детских лет, к приятной мечте о красивой гражданской своей постановке. Он, например, 
        чрезвычайно любил свое положение «гонимого» и, так сказать, «ссыльного». В этих обоих словечках есть своего рода 
        классический блеск, соблазнивший его раз навсегда, и, возвышая его потом постепенно в собственном мнении, 
        в продолжение столь многих лет, довел его наконец до некоторого весьма высокого и приятного для самолюбия пьедестала. 
        В одном сатирическом английском романе прошлого столетия некто Гулливер, возвратясь из страны лилипутов, 
        где люди были всего в какие-нибудь два вершка росту, до того приучился считать себя между ними великаном, 
        что, и ходя по улицам Лондона, невольно кричал прохожим и экипажам, чтоб они пред ним сворачивали и остерегались, 
        чтоб он как-нибудь их не раздавил, воображая, что он всё еще великан, а они маленькие. За это смеялись над ним 
        и бранили его, а грубые кучера даже стегали великана кнутьями; но справедливо ли? Чего не может сделать привычка? 
        Привычка привела почти к тому же и Степана Трофимовича, но еще в более невинном и безобидном виде, если можно так
        выразиться, потому что прекраснейший был человек.

        Я даже так думаю, что под конец его все и везде позабыли; но уже никак ведь нельзя сказать, что и прежде совсем не знали.";

        $user = new User(
            id: null,
            email: 'test@mail.ru',
            name: new FullName(
                firstName: 'Алсу',
                lastName: 'Камалова',
                middleName: null
            ),
            roles: ['ROLE_USER']
        );

        $task = new Task(
            id: null,
            title: 'Задача с длинным описанием',
            owner: $user,
            priority: TaskPriority::fromKey('low')
        );

        $this->expectException(\InvalidArgumentException::class);

        $task->updateDescription($longDescription);
    }
}
