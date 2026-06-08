<?php return ['title' => '🔨 Практика: REST API', 'content' => <<<'HTML'
<h1>🔨 Практика: REST API для блога</h1>

<div class="practice-task">
    <h3>Задание</h3>
    <p>Создай REST API для блога в папке <code>api/</code>:</p>
    <ol>
        <li>GET <code>/api/articles</code> — список статей (с пагинацией)</li>
        <li>GET <code>/api/articles/{id}</code> — одна статья</li>
        <li>POST <code>/api/articles</code> — создать статью (требует токен)</li>
        <li>PUT <code>/api/articles/{id}</code> — обновить статью</li>
        <li>DELETE <code>/api/articles/{id}</code> — удалить статью</li>
        <li>Аутентификация через Bearer токен</li>
    </ol>
</div>

<h2>Точка входа api/index.php</h2>
<pre><code class="language-php">&lt;?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

function json_response(mixed $data, int $code = 200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function json_error(string $message, int $code = 400): never {
    json_response(['error' => $message], $code);
}

// Роутинг
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = str_replace('/api', '', $uri);
$parts  = explode('/', trim($uri, '/'));

// Подключение к БД
$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER, DB_PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

// Маршруты
if ($parts[0] === 'articles') {
    $id = isset($parts[1]) ? (int)$parts[1] : null;

    match(true) {
        $method === 'GET'    && $id === null  => getArticles($pdo),
        $method === 'GET'    && $id !== null  => getArticle($pdo, $id),
        $method === 'POST'                    => createArticle($pdo),
        $method === 'PUT'    && $id !== null  => updateArticle($pdo, $id),
        $method === 'DELETE' && $id !== null  => deleteArticle($pdo, $id),
        default => json_error("Маршрут не найден", 404),
    };
}</code></pre>

<h2>Функции обработчиков</h2>
<pre><code class="language-php">function getArticles(PDO $pdo): void {
    $page    = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(50, max(1, (int)($_GET['per_page'] ?? 10)));
    $offset  = ($page - 1) * $perPage;

    $total = (int)$pdo->query("SELECT COUNT(*) FROM article WHERE isPublished=1")->fetchColumn();
    $stmt  = $pdo->prepare("SELECT id,title,views,createdAt FROM article WHERE isPublished=1 ORDER BY createdAt DESC LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);

    json_response([
        'data'  => $stmt->fetchAll(),
        'meta'  => ['total' => $total, 'page' => $page, 'per_page' => $perPage],
    ]);
}

function getArticle(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare("SELECT * FROM article WHERE id = ? AND isPublished = 1");
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) json_error("Статья не найдена", 404);

    json_response(['data' => $article]);
}

function requireAuth(PDO $pdo): array {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!str_starts_with($header, 'Bearer ')) {
        json_error("Требуется авторизация", 401);
    }

    $token = substr($header, 7);
    $stmt  = $pdo->prepare("SELECT * FROM user WHERE api_token = ?");
    $stmt->execute([hash('sha256', $token)]);
    $user  = $stmt->fetch();

    if (!$user) json_error("Неверный токен", 401);
    return $user;
}

function createArticle(PDO $pdo): void {
    $user = requireAuth($pdo);
    $body = json_decode(file_get_contents('php://input'), true);

    $title   = trim($body['title']   ?? '');
    $content = trim($body['content'] ?? '');

    if (strlen($title) < 3)    json_error("Заголовок слишком короткий");
    if (strlen($content) < 10) json_error("Контент слишком короткий");

    $stmt = $pdo->prepare("INSERT INTO article (userId, title, content, createdAt) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user['id'], $title, $content]);

    json_response(['data' => ['id' => $pdo->lastInsertId()]], 201);
}</code></pre>
HTML];
