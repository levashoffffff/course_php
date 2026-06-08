<?php return ['title' => 'Laravel — установка и структура', 'content' => <<<'HTML'
<h1>Laravel — установка и структура проекта</h1>
<p>Laravel — самый популярный PHP фреймворк. Элегантный синтаксис, мощные инструменты, огромное сообщество. Знание Laravel = доступ к 80% PHP вакансий.</p>

<h2>Установка</h2>
<pre><code class="language-bash"># Через Composer
composer create-project laravel/laravel my-blog

# Или через Laravel installer
composer global require laravel/installer
laravel new my-blog

# Запустить dev сервер
cd my-blog
php artisan serve
# → http://localhost:8000</code></pre>

<h2>Структура проекта</h2>
<pre><code class="language-bash">my-blog/
├── app/
│   ├── Http/
│   │   ├── Controllers/     ← контроллеры
│   │   └── Middleware/      ← промежуточные обработчики
│   ├── Models/              ← Eloquent модели
│   └── Providers/           ← сервис-провайдеры
├── config/                  ← конфиги (database, mail, cache...)
├── database/
│   ├── migrations/          ← миграции БД
│   └── seeders/             ← тестовые данные
├── public/                  ← точка входа (index.php), assets
├── resources/
│   └── views/               ← Blade шаблоны
├── routes/
│   ├── web.php              ← HTTP маршруты
│   └── api.php              ← API маршруты
├── storage/                 ← логи, кэш, загруженные файлы
├── tests/                   ← тесты
├── .env                     ← переменные окружения
└── artisan                  ← CLI инструмент Laravel</code></pre>

<h2>Файл .env — конфигурация</h2>
<pre><code class="language-ini">APP_NAME=MyBlog
APP_ENV=local
APP_KEY=base64:...        # генерируется автоматически
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_blog
DB_USERNAME=root
DB_PASSWORD=root

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=you@gmail.com
MAIL_PASSWORD=secret

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis</code></pre>

<h2>Artisan — командная строка Laravel</h2>
<pre><code class="language-bash"># Список всех команд
php artisan list

# Создать контроллер
php artisan make:controller ArticleController

# Создать модель + миграцию + контроллер
php artisan make:model Article -mc

# Создать миграцию
php artisan make:migration create_articles_table

# Запустить миграции
php artisan migrate

# Откатить последнюю миграцию
php artisan migrate:rollback

# Очистить кэш конфига
php artisan config:clear

# Запустить интерактивную консоль (REPL)
php artisan tinker</code></pre>

<h2>Сервис-контейнер (Dependency Injection)</h2>
<p>Laravel автоматически резолвит зависимости — тебе не нужно делать <code>new</code> вручную:</p>
<pre><code class="language-php">// Без Laravel:
$pdo  = new PDO("mysql:...", "root", "root");
$repo = new ArticleRepository($pdo);
$service = new ArticleService($repo);
$controller = new ArticleController($service);

// В Laravel — просто указываешь тип в конструкторе:
class ArticleController extends Controller
{
    public function __construct(
        private ArticleService $service  // Laravel сам создаст
    ) {}
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Всё что ты знаешь — уже используется в Laravel</div>
    <ul>
        <li>PDO → Eloquent ORM (обёртка над PDO)</li>
        <li>Сессии → Laravel Session (та же концепция, лучший API)</li>
        <li>Ручной роутинг → routes/web.php (удобный DSL)</li>
        <li>htmlspecialchars() → {{ $var }} в Blade (автоматически)</li>
        <li>Composer → уже интегрирован</li>
    </ul>
</div>
HTML];
