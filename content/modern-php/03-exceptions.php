<?php return ['title' => 'Исключения и обработка ошибок', 'content' => <<<'HTML'
<h1>Исключения и обработка ошибок</h1>
<p>Правильная обработка ошибок — признак профессионального кода.</p>

<h2>try / catch / finally</h2>
<pre><code class="language-php">try {
    $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "wrong_password");
} catch (PDOException $e) {
    // Поймали специфичное исключение
    error_log("БД недоступна: " . $e->getMessage());
    die("Сервис временно недоступен");
} catch (Exception $e) {
    // Поймали любое другое исключение
    error_log($e->getMessage());
} finally {
    // Выполняется ВСЕГДА — и при успехе, и при ошибке
    // Используется для закрытия ресурсов
    echo "Попытка подключения завершена";
}</code></pre>

<h2>Иерархия исключений</h2>
<pre><code class="language-php">namespace App\Exceptions;

// Базовое исключение приложения
class AppException extends \RuntimeException {}

// Специфичные исключения
class NotFoundException extends AppException {
    public function __construct(string $resource, int|string $id) {
        parent::__construct("$resource [$id] не найден", 404);
    }
}

class ValidationException extends AppException {
    public function __construct(private array $errors) {
        parent::__construct("Ошибка валидации", 422);
    }

    public function getErrors(): array {
        return $this->errors;
    }
}

class UnauthorizedException extends AppException {
    public function __construct() {
        parent::__construct("Требуется авторизация", 401);
    }
}

class ForbiddenException extends AppException {
    public function __construct() {
        parent::__construct("Нет доступа", 403);
    }
}</code></pre>

<h2>Использование в коде</h2>
<pre><code class="language-php">use App\Exceptions\{NotFoundException, ValidationException, ForbiddenException};

function getArticle(PDO $pdo, int $id, ?array $user): array {
    $stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) {
        throw new NotFoundException("Article", $id);
    }

    if (!$article['isPublished'] && $user === null) {
        throw new ForbiddenException();
    }

    return $article;
}

// Обработка в контроллере
try {
    $article = getArticle($pdo, $id, $currentUser);
} catch (NotFoundException $e) {
    http_response_code(404);
    require 'templates/404.php';
    exit;
} catch (ForbiddenException $e) {
    http_response_code(403);
    require 'templates/403.php';
    exit;
}</code></pre>

<h2>Глобальный обработчик исключений</h2>
<pre><code class="language-php">// В начале приложения
set_exception_handler(function (Throwable $e) {
    // Логируем
    error_log($e->getMessage() . "\n" . $e->getTraceAsString());

    // Показываем пользователю
    http_response_code($e->getCode() ?: 500);

    if ($_ENV['APP_DEBUG'] ?? false) {
        echo "&lt;pre&gt;" . $e . "&lt;/pre&gt;"; // только в разработке!
    } else {
        require 'templates/error.php';
    }
});

set_error_handler(function (int $severity, string $message, string $file, int $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});</code></pre>

<h2>Логирование через error_log</h2>
<pre><code class="language-php">// Лог в файл
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/php_errors.log');

// Запись в лог
error_log("Пользователь $userId не найден");
error_log(print_r($data, true)); // массив в лог

// Уровни логирования (вручную)
function logError(string $message, array $context = []): void {
    $entry = date('Y-m-d H:i:s') . " ERROR: $message";
    if ($context) $entry .= " " . json_encode($context);
    file_put_contents(__DIR__ . '/logs/app.log', $entry . "\n", FILE_APPEND);
}</code></pre>
HTML];
