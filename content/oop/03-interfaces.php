<?php return ['title' => 'Интерфейсы и абстрактные классы', 'content' => <<<'HTML'
<h1>Интерфейсы и абстрактные классы</h1>

<h2>Интерфейс</h2>
<p>Интерфейс — контракт. Он говорит "этот класс УМЕЕТ делать то-то". Никакой реализации, только подпись методов.</p>
<pre><code class="language-php">interface Notifiable {
    public function sendNotification(string $message): bool;
}

interface Loggable {
    public function log(string $action): void;
}

// Класс может реализовывать несколько интерфейсов
class User implements Notifiable, Loggable {
    public function sendNotification(string $message): bool {
        // реальная реализация
        mail($this->email, "Уведомление", $message);
        return true;
    }

    public function log(string $action): void {
        file_put_contents('user.log', date('Y-m-d H:i:s') . " [$this->name] $action\n", FILE_APPEND);
    }
}</code></pre>

<h3>Интерфейс для хранилища (Repository Pattern)</h3>
<pre><code class="language-php">interface ArticleRepositoryInterface {
    public function findById(int $id): ?array;
    public function findAll(int $page, int $perPage): array;
    public function create(array $data): int;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

class MysqlArticleRepository implements ArticleRepositoryInterface {
    public function __construct(private PDO $pdo) {}

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM article WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // ... реализация остальных методов
}

// Можно заменить на другое хранилище не меняя остальной код!
class RedisArticleRepository implements ArticleRepositoryInterface {
    // реализация через Redis
}</code></pre>

<h2>Абстрактный класс</h2>
<p>Частичная реализация. Нельзя создать объект абстрактного класса напрямую.</p>
<pre><code class="language-php">abstract class BaseController {
    protected PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Конкретный метод — реализован
    protected function redirect(string $url): void {
        header("Location: $url");
        exit;
    }

    protected function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Абстрактный метод — каждый наследник реализует сам
    abstract public function index(): void;
    abstract public function show(int $id): void;
}

class ArticleController extends BaseController {
    public function index(): void {
        $articles = $this->pdo->query("SELECT * FROM article")->fetchAll();
        // render template...
    }

    public function show(int $id): void {
        $stmt = $this->pdo->prepare("SELECT * FROM article WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch();

        if (!$article) {
            http_response_code(404);
            return;
        }
        // render template...
    }
}</code></pre>

<h2>Интерфейс vs Абстрактный класс</h2>
<table style="width:100%; border-collapse:collapse; margin:16px 0;">
    <tr style="background:#1e293b;">
        <th style="padding:10px; border:1px solid #334155;"></th>
        <th style="padding:10px; border:1px solid #334155;">Интерфейс</th>
        <th style="padding:10px; border:1px solid #334155;">Абстрактный класс</th>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Реализация</td>
        <td style="padding:8px; border:1px solid #334155;">Нет</td>
        <td style="padding:8px; border:1px solid #334155;">Частичная</td>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Множественность</td>
        <td style="padding:8px; border:1px solid #334155;">Класс реализует много</td>
        <td style="padding:8px; border:1px solid #334155;">Только один родитель</td>
    </tr>
    <tr>
        <td style="padding:8px; border:1px solid #334155;">Когда использовать</td>
        <td style="padding:8px; border:1px solid #334155;">Контракт возможностей</td>
        <td style="padding:8px; border:1px solid #334155;">Общая база с разными деталями</td>
    </tr>
</table>
HTML];
