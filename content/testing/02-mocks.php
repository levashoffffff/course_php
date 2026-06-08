<?php return ['title' => 'Моки и стабы', 'content' => <<<'HTML'
<h1>Моки и стабы</h1>
<p>Моки позволяют тестировать код в изоляции — без реальной базы данных, без отправки email, без обращения к API.</p>

<div class="info-box info">
    <div class="info-box-title">💡 Стаб vs Мок</div>
    <p><strong>Stub (стаб)</strong> — заглушка, которая возвращает заготовленные данные. Нас не интересует как её вызвали.<br>
    <strong>Mock (мок)</strong> — стаб + проверка, что метод был вызван определённым образом (сколько раз, с какими аргументами).</p>
</div>

<h2>Зачем нужны моки</h2>
<pre><code class="language-php">// БЕЗ мока: этот тест отправляет реальное письмо каждый раз!
class UserService {
    public function register(string $email, string $name): User {
        $user = $this->repo->create($email, $name);
        $this->mailer->send($email, "Добро пожаловать, $name!");  // ← проблема
        return $user;
    }
}

// С моком: тест быстрый, без побочных эффектов
</code></pre>

<h2>Создание мока через PHPUnit</h2>
<pre><code class="language-php">use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    public function test_register_sends_welcome_email(): void
    {
        // 1. Создаём мок для MailerInterface
        $mailer = $this->createMock(MailerInterface::class);

        // 2. Настраиваем ожидание: send() должен быть вызван ровно один раз
        $mailer->expects($this->once())
               ->method('send')
               ->with(
                   $this->equalTo('artur@test.com'),
                   $this->stringContains('Artur')
               );

        // 3. Мок репозитория — просто возвращает объект
        $repo = $this->createStub(UserRepositoryInterface::class);
        $repo->method('create')->willReturn(new User(1, 'artur@test.com', 'Artur'));

        // 4. Тестируем
        $service = new UserService($repo, $mailer);
        $service->register('artur@test.com', 'Artur');
        // PHPUnit сам проверит, что send() был вызван
    }
}</code></pre>

<h2>Матчеры для проверки аргументов</h2>
<pre><code class="language-php">// Точное значение
->with($this->equalTo('hello'))

// Любое значение
->with($this->anything())

// Строка содержит подстроку
->with($this->stringContains('error'))

// Массив содержит ключ
->with($this->arrayHasKey('email'))

// Инстанс класса
->with($this->isInstanceOf(User::class))

// Несколько аргументов
->with(
    $this->equalTo(42),
    $this->anything(),
    $this->isTrue()
)</code></pre>

<h2>Контроль количества вызовов</h2>
<pre><code class="language-php">// Ровно один раз
$mock->expects($this->once())->method('save');

// Ни разу (проверяем что метод НЕ вызвался)
$mock->expects($this->never())->method('delete');

// Ровно N раз
$mock->expects($this->exactly(3))->method('log');

// Хотя бы один раз
$mock->expects($this->atLeastOnce())->method('send');

// Любое количество (по умолчанию)
$mock->expects($this->any())->method('get');</code></pre>

<h2>willReturn и willThrowException</h2>
<pre><code class="language-php">// Вернуть значение
$repo->method('find')->willReturn($user);

// Возвращать разные значения при последовательных вызовах
$repo->method('find')
     ->willReturnOnConsecutiveCalls($user1, $user2, null);

// Бросить исключение
$repo->method('save')
     ->willThrowException(new \RuntimeException("DB error"));

// Вызвать callback
$repo->method('find')
     ->willReturnCallback(function (int $id) {
         return $id > 0 ? new User($id) : null;
     });</code></pre>

<h2>Пример: тест с несколькими зависимостями</h2>
<pre><code class="language-php">class ArticleServiceTest extends TestCase
{
    public function test_publish_notifies_followers(): void
    {
        $article = new Article(id: 1, userId: 42, isPublished: false);
        $author  = new User(id: 42, email: 'artur@test.com');

        $articleRepo = $this->createMock(ArticleRepositoryInterface::class);
        $articleRepo->method('findById')->willReturn($article);
        $articleRepo->expects($this->once())->method('save');

        $userRepo = $this->createStub(UserRepositoryInterface::class);
        $userRepo->method('findById')->willReturn($author);

        $notifications = $this->createMock(NotificationService::class);
        $notifications->expects($this->once())
                      ->method('notifyFollowers')
                      ->with($author, $article);

        $service = new ArticleService($articleRepo, $userRepo, $notifications);
        $service->publish(articleId: 1, userId: 42);
    }

    public function test_publish_forbidden_for_other_user(): void
    {
        $article = new Article(id: 1, userId: 99, isPublished: false);

        $articleRepo = $this->createStub(ArticleRepositoryInterface::class);
        $articleRepo->method('findById')->willReturn($article);

        $service = new ArticleService($articleRepo,
            $this->createStub(UserRepositoryInterface::class),
            $this->createStub(NotificationService::class)
        );

        $this->expectException(ForbiddenException::class);
        $service->publish(articleId: 1, userId: 42); // userId != article->userId
    }
}</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Не мокай всё подряд</div>
    <p>Мокать нужно только внешние зависимости: БД, email, HTTP, файловая система. Value objects, простые классы и массивы — используй напрямую. Код с 10 моками в тесте — признак плохой архитектуры.</p>
</div>
HTML];
