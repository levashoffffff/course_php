<?php return ['title' => 'PSR стандарты', 'content' => <<<'HTML'
<h1>PSR стандарты</h1>
<p>PSR (PHP Standards Recommendations) — стандарты PHP-сообщества. Следование им делает код универсальным и читаемым.</p>

<h2>PSR-1 и PSR-12 — Стиль кода</h2>
<pre><code class="language-php">&lt;?php

// ✅ PSR-12 — правильно
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use App\Services\ArticleService;

class ArticleController
{
    public function __construct(
        private ArticleService $service,
    ) {
    }

    public function index(): void
    {
        $articles = $this->service->getPublished();
        // ...
    }
}

// ❌ Нарушения PSR
class articleController {            // класс с маленькой буквы
    function Index() {               // метод с большой буквы
        $Articles = [];              // переменная с большой буквы
        if($x){echo "no spaces";}   // нет пробелов
    }
}</code></pre>

<h2>PSR-4 — Автозагрузка</h2>
<pre><code class="language-json">// composer.json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
// Файл src/Models/User.php → class App\Models\User
// Файл src/Services/Auth.php → class App\Services\Auth</code></pre>

<h2>PSR-3 — Логирование</h2>
<p>Стандартный интерфейс для логгеров. Monolog его реализует:</p>
<pre><code class="language-php">// Monolog реализует PSR-3
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$log = new Logger('app');
$log->pushHandler(new StreamHandler('logs/app.log', Logger::DEBUG));

$log->debug('Запрос к БД', ['query' => $sql]);
$log->info('Пользователь залогинился', ['userId' => $id]);
$log->warning('Попытка входа с неверным паролем', ['email' => $email]);
$log->error('Ошибка отправки email', ['exception' => $e->getMessage()]);</code></pre>

<h2>PSR-7 — HTTP сообщения</h2>
<p>Стандартные интерфейсы для Request и Response (используется в Slim, Laravel, Symfony):</p>
<pre><code class="language-php">// Пример с Slim Framework (PSR-7/15)
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

$app->get('/articles', function (Request $request, Response $response): Response {
    $params = $request->getQueryParams(); // GET параметры
    $page   = (int)($params['page'] ?? 1);

    $articles = $this->get(ArticleRepository::class)->findAll($page);
    $response->getBody()->write(json_encode($articles));

    return $response->withHeader('Content-Type', 'application/json');
});</code></pre>

<h2>declare(strict_types=1)</h2>
<pre><code class="language-php">&lt;?php
declare(strict_types=1); // ПЕРВОЙ строкой в файле

function add(int $a, int $b): int {
    return $a + $b;
}

add(1, 2);      // OK
add(1, "2");    // TypeError без strict_types PHP приведёт "2" к 2
                // С strict_types — TypeError: ожидается int, получена string</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Используй declare(strict_types=1) всегда</div>
    <p>Строгая типизация помогает ловить ошибки типов на этапе разработки, а не в продакшне. Добавляй в каждый PHP файл.</p>
</div>

<h2>Инструменты для проверки стандартов</h2>
<pre><code class="language-bash"># PHP_CodeSniffer — проверка PSR-12
composer require --dev squizlabs/php_codesniffer
./vendor/bin/phpcs --standard=PSR12 src/

# PHP-CS-Fixer — автоматическое исправление
composer require --dev friendsofphp/php-cs-fixer
./vendor/bin/php-cs-fixer fix src/</code></pre>
HTML];
