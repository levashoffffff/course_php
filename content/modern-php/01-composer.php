<?php return ['title' => 'Composer — менеджер пакетов', 'content' => <<<'HTML'
<h1>Composer</h1>
<p>Composer — менеджер зависимостей для PHP. Как npm для JavaScript. Позволяет подключать готовые библиотеки одной командой.</p>

<h2>Установка и инициализация</h2>
<pre><code class="language-bash"># Установка Composer (глобально)
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
mv composer.phar /usr/local/bin/composer

# Инициализация проекта
composer init

# Проверить версию
composer --version</code></pre>

<h2>composer.json</h2>
<pre><code class="language-json">{
    "name": "artur/myblog",
    "description": "My PHP Blog",
    "require": {
        "php": "^8.1",
        "phpmailer/phpmailer": "^6.8",
        "vlucas/phpdotenv": "^5.5"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}</code></pre>

<h2>Основные команды</h2>
<pre><code class="language-bash">composer require phpmailer/phpmailer    # установить пакет
composer require --dev phpunit/phpunit  # dev-зависимость

composer install    # установить все из composer.lock
composer update     # обновить зависимости
composer dump-autoload  # обновить автозагрузчик

# Поиск пакетов
composer search pdf
# Или на packagist.org</code></pre>

<h2>Автозагрузка PSR-4</h2>
<pre><code class="language-json">// composer.json
"autoload": {
    "psr-4": {
        "App\\": "src/"
    }
}</code></pre>
<pre><code class="language-bash">composer dump-autoload</code></pre>
<pre><code class="language-php">// src/Controllers/ArticleController.php
namespace App\Controllers;

class ArticleController {
    public function index(): void {
        // ...
    }
}

// index.php
require 'vendor/autoload.php';

$controller = new App\Controllers\ArticleController();
// или
use App\Controllers\ArticleController;
$controller = new ArticleController();</code></pre>

<h2>Популярные пакеты</h2>
<pre><code class="language-bash">composer require phpmailer/phpmailer    # Отправка email
composer require vlucas/phpdotenv      # .env файлы
composer require guzzlehttp/guzzle     # HTTP клиент
composer require monolog/monolog       # Логирование
composer require ramsey/uuid           # UUID генератор
composer require intervention/image   # Работа с изображениями
composer require symfony/validator    # Валидация данных</code></pre>

<h2>.env файлы через phpdotenv</h2>
<pre><code class="language-bash"># .env
DB_HOST=localhost
DB_NAME=blog
DB_USER=root
DB_PASS=secret
MAIL_HOST=smtp.mail.ru
MAIL_USER=artur@mail.ru</code></pre>

<pre><code class="language-php">require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$host = $_ENV['DB_HOST']; // localhost
$name = $_ENV['DB_NAME']; // blog</code></pre>

<div class="info-box warn">
    <div class="info-box-title">⚠️ .env в .gitignore</div>
    <p>Никогда не коммить <code>.env</code> в репозиторий — там пароли и ключи! Добавь в <code>.gitignore</code>. Храни пример в <code>.env.example</code> без реальных значений.</p>
</div>
HTML];
