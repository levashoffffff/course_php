<?php return ['title' => 'Паттерны проектирования', 'content' => <<<'HTML'
<h1>Паттерны проектирования</h1>
<p>Паттерн — проверенное решение типичной проблемы. Это не готовый код, а концепция.</p>

<h2>Singleton — один объект</h2>
<p>Гарантирует что класс имеет только один экземпляр:</p>
<pre><code class="language-php">class Config {
    private static ?self $instance = null;
    private array $data = [];

    private function __construct() {
        $this->data = require __DIR__ . '/config.php';
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function get(string $key, mixed $default = null): mixed {
        return $this->data[$key] ?? $default;
    }
}

$dbHost = Config::getInstance()->get('db_host');</code></pre>

<h2>Repository — абстракция хранилища</h2>
<p>Изолирует работу с БД от бизнес-логики:</p>
<pre><code class="language-php">interface UserRepositoryInterface {
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function save(User $user): void;
    public function delete(int $id): void;
}

class PdoUserRepository implements UserRepositoryInterface {
    public function __construct(private PDO $pdo) {}

    public function findById(int $id): ?User {
        $stmt = $this->pdo->prepare("SELECT * FROM user WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? User::fromArray($data) : null;
    }
    // ...
}</code></pre>

<h2>Service Layer — бизнес-логика</h2>
<p>Service содержит бизнес-логику, использует Repository для данных:</p>
<pre><code class="language-php">class ArticleService {
    public function __construct(
        private ArticleRepositoryInterface $articles,
        private UserRepositoryInterface $users,
        private NotificationService $notifications,
    ) {}

    public function publish(int $articleId, int $userId): void {
        $article = $this->articles->findById($articleId);
        if (!$article) throw new NotFoundException("Article", $articleId);

        if ($article->userId !== $userId) throw new ForbiddenException();
        if ($article->isPublished) throw new \LogicException("Уже опубликовано");

        $article->publish();
        $this->articles->save($article);

        $author = $this->users->findById($userId);
        $this->notifications->notifyFollowers($author, $article);
    }
}

// Controller становится тонким:
class ArticleController {
    public function __construct(private ArticleService $service) {}

    public function publish(int $id): void {
        $this->service->publish($id, $this->auth->userId());
        $this->redirect('/articles/' . $id);
    }
}</code></pre>

<h2>Observer — подписчики на события</h2>
<pre><code class="language-php">interface EventListener {
    public function handle(array $event): void;
}

class EventDispatcher {
    private array $listeners = [];

    public function listen(string $event, EventListener $listener): void {
        $this->listeners[$event][] = $listener;
    }

    public function dispatch(string $event, array $data = []): void {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener->handle($data);
        }
    }
}

class SendWelcomeEmail implements EventListener {
    public function handle(array $event): void {
        mail($event['user']['email'], "Добро пожаловать!", "...");
    }
}

// Регистрация
$events->listen('user.registered', new SendWelcomeEmail());
$events->listen('user.registered', new CreateUserProfile());

// Вызов
$events->dispatch('user.registered', ['user' => $user]);</code></pre>

<h2>Factory — фабрика объектов</h2>
<pre><code class="language-php">class NotificationFactory {
    public static function create(string $type): NotificationInterface {
        return match($type) {
            'email'  => new EmailNotification(),
            'sms'    => new SmsNotification(),
            'push'   => new PushNotification(),
            default  => throw new \InvalidArgumentException("Неизвестный тип: $type"),
        };
    }
}

$notification = NotificationFactory::create('email');
$notification->send($user, "Ваша статья опубликована");</code></pre>
HTML];
