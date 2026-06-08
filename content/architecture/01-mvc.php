<?php return ['title' => 'MVC паттерн', 'content' => <<<'HTML'
<h1>MVC — Model-View-Controller</h1>
<p>MVC — самый популярный архитектурный паттерн в веб-разработке. Разделяет приложение на три части.</p>

<h2>Что такое MVC</h2>
<ul>
    <li><strong>Model</strong> — данные и бизнес-логика (работа с БД)</li>
    <li><strong>View</strong> — представление (HTML шаблоны)</li>
    <li><strong>Controller</strong> — обработка запросов, связующее звено</li>
</ul>

<pre><code class="language-bash">Запрос → Router → Controller → Model → (данные) → View → Ответ</code></pre>

<h2>Реализация MVC для блога</h2>

<h3>Router</h3>
<pre><code class="language-php">// src/Router.php
class Router {
    private array $routes = [];

    public function get(string $path, callable $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void {
        $handler = $this->routes[$method][$uri] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo "Страница не найдена";
            return;
        }

        call_user_func($handler);
    }
}

// index.php
$router = new Router();

$router->get('/',                   [ArticleController::class, 'index']);
$router->get('/article',            [ArticleController::class, 'show']);
$router->get('/article/create',     [ArticleController::class, 'create']);
$router->post('/article/store',     [ArticleController::class, 'store']);
$router->get('/article/edit',       [ArticleController::class, 'edit']);
$router->post('/article/update',    [ArticleController::class, 'update']);
$router->post('/article/delete',    [ArticleController::class, 'destroy']);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);</code></pre>

<h3>Model — ArticleModel</h3>
<pre><code class="language-php">// src/Models/ArticleModel.php
namespace App\Models;

class ArticleModel {
    public function __construct(private \PDO $pdo) {}

    public function getPublished(int $page, int $perPage): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->pdo->prepare("
            SELECT a.*, u.name AS authorName
            FROM article a JOIN user u ON a.userId = u.id
            WHERE a.isPublished = 1
            ORDER BY a.createdAt DESC LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }

    public function countPublished(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM article WHERE isPublished=1")->fetchColumn();
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM article WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->pdo->prepare("INSERT INTO article (userId,title,content,createdAt) VALUES (?,?,?,NOW())");
        $stmt->execute([$data['userId'], $data['title'], $data['content']]);
        return (int)$this->pdo->lastInsertId();
    }
}</code></pre>

<h3>Controller</h3>
<pre><code class="language-php">// src/Controllers/ArticleController.php
namespace App\Controllers;

use App\Models\ArticleModel;

class ArticleController extends BaseController {
    private ArticleModel $model;

    public function __construct(\PDO $pdo) {
        parent::__construct($pdo);
        $this->model = new ArticleModel($pdo);
    }

    public function index(): void {
        $page     = max(1, (int)($_GET['page'] ?? 1));
        $articles = $this->model->getPublished($page, 10);
        $total    = $this->model->countPublished();
        $pages    = (int)ceil($total / 10);

        $this->render('articles/index', compact('articles', 'pages', 'page'));
    }

    public function store(): void {
        $this->requireAuth();

        $title   = trim($_POST['title']   ?? '');
        $content = trim($_POST['content'] ?? '');
        $errors  = [];

        if (strlen($title) < 3)    $errors[] = "Заголовок слишком короткий";
        if (strlen($content) < 10) $errors[] = "Текст слишком короткий";

        if ($errors) {
            $this->redirect('/article/create?error=1');
        }

        $id = $this->model->create([
            'userId'  => $this->auth->user()['id'],
            'title'   => $title,
            'content' => $content,
        ]);

        $this->redirect('/article?id=' . $id);
    }
}</code></pre>

<h3>View — шаблон</h3>
<pre><code class="language-php">// views/articles/index.php
&lt;?php foreach ($articles as $article): ?&gt;
&lt;article&gt;
    &lt;h2&gt;&lt;a href="/article?id=&lt;?= $article['id'] ?&gt;"&gt;
        &lt;?= htmlspecialchars($article['title']) ?&gt;
    &lt;/a&gt;&lt;/h2&gt;
    &lt;p&gt;Автор: &lt;?= htmlspecialchars($article['authorName']) ?&gt;&lt;/p&gt;
&lt;/article&gt;
&lt;?php endforeach; ?&gt;</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 MVC в реальных фреймворках</div>
    <p>Laravel, Symfony, Slim — все используют MVC. Изучив этот паттерн, ты поймёшь любой из них. Основная идея: Controller обрабатывает запрос, Model работает с данными, View отображает результат.</p>
</div>
HTML];
