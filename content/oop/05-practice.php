<?php return ['title' => '🔨 Практика: Блог на ООП', 'content' => <<<'HTML'
<h1>🔨 Практика: Рефакторинг блога на ООП</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Возьми процедурный блог из Модуля 3 и переведи его на ООП:</p>
    <ol>
        <li>Создай класс <code>Database</code> — Singleton для PDO соединения</li>
        <li>Создай класс <code>ArticleRepository</code> с методами CRUD</li>
        <li>Создай класс <code>UserRepository</code> с методами для пользователей</li>
        <li>Создай класс <code>Auth</code> для авторизации</li>
        <li>Создай базовый <code>Controller</code> с общими методами</li>
    </ol>
</div>

<h2>Database — Singleton</h2>
<pre><code class="language-php">class Database {
    private static ?PDO $instance = null;

    private function __construct() {} // нельзя создать через new
    private function __clone() {}     // нельзя клонировать

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            self::$instance = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$instance;
    }
}

// Использование
$pdo = Database::getInstance();</code></pre>

<h2>ArticleRepository</h2>
<pre><code class="language-php">class ArticleRepository {
    public function __construct(private PDO $pdo) {}

    public function findAll(int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->pdo->prepare("
            SELECT a.*, u.name AS authorName
            FROM article a JOIN user u ON a.userId = u.id
            WHERE a.isPublished = 1
            ORDER BY a.createdAt DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM article WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function countPublished(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM article WHERE isPublished=1")->fetchColumn();
    }

    public function create(array $data): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO article (userId, title, content, img, createdAt)
            VALUES (:userId, :title, :content, :img, NOW())
        ");
        $stmt->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("UPDATE article SET title=:title, content=:content, img=:img WHERE id=:id");
        return $stmt->execute([...$data, 'id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->pdo->prepare("DELETE FROM article WHERE id=?")->execute([$id]);
    }

    public function incrementViews(int $id): void {
        $this->pdo->prepare("UPDATE article SET views = views + 1 WHERE id = ?")->execute([$id]);
    }
}</code></pre>

<h2>Auth — класс авторизации</h2>
<pre><code class="language-php">class Auth {
    private ?array $user = null;

    public function __construct(private PDO $pdo) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function attempt(string $email, string $password): bool {
        $stmt = $this->pdo->prepare("SELECT * FROM user WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['userId'] = $user['id'];
        $this->user = $user;
        return true;
    }

    public function logout(): void {
        unset($_SESSION['userId']);
        $this->user = null;
        session_destroy();
    }

    public function user(): ?array {
        if ($this->user) return $this->user;

        $userId = $_SESSION['userId'] ?? null;
        if (!$userId) return null;

        $stmt = $this->pdo->prepare("SELECT * FROM user WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $this->user = $stmt->fetch() ?: null;
        return $this->user;
    }

    public function check(): bool {
        return $this->user() !== null;
    }

    public function isAdmin(): bool {
        return (bool)($this->user()['isAdmin'] ?? false);
    }

    public function requireAuth(): void {
        if (!$this->check()) {
            header('Location: /?act=login');
            exit;
        }
    }
}

// Использование
$auth = new Auth($pdo);
$auth->requireAuth(); // редирект если не залогинен
$user = $auth->user();
echo $user['name'];</code></pre>
HTML];
