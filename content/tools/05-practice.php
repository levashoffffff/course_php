<?php return ['title' => '🔨 Практика: Production-ready сервер', 'content' => <<<'HTML'
<h1>🔨 Практика: Production-ready окружение</h1>

<div class="practice-task">
    <h3>Финальное задание курса</h3>
    <p>Подними блог из предыдущих практик в Docker с Redis кэшом, оптимизированными запросами и cron-задачей:</p>
    <ol>
        <li>Docker Compose: PHP-FPM + Nginx + MySQL + Redis</li>
        <li>Кэшировать список популярных статей в Redis (TTL 10 мин)</li>
        <li>Добавить индексы на горячие запросы</li>
        <li>CLI скрипт для очистки старых сессий</li>
        <li>Cron задача: еженедельный дайджест</li>
        <li>EXPLAIN проверить что индексы работают</li>
    </ol>
</div>

<h2>docker-compose.yml</h2>
<pre><code class="language-yaml">version: '3.8'

services:
  app:
    build: .
    volumes:
      - .:/var/www
    networks:
      - app_network
    depends_on:
      - db
      - redis

  nginx:
    image: nginx:alpine
    ports:
      - "8080:80"
    volumes:
      - .:/var/www
      - ./docker/nginx.conf:/etc/nginx/conf.d/default.conf
    networks:
      - app_network
    depends_on:
      - app

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: blog
      MYSQL_ROOT_PASSWORD: secret
    volumes:
      - db_data:/var/lib/mysql
      - ./database.sql:/docker-entrypoint-initdb.d/schema.sql
    networks:
      - app_network

  redis:
    image: redis:alpine
    networks:
      - app_network

networks:
  app_network:
    driver: bridge

volumes:
  db_data:</code></pre>

<h2>Кэширование в коде</h2>
<pre><code class="language-php">// functions/cache.php
function cache(string $key, callable $callback, int $ttl = 300): mixed
{
    global $redis;

    $cached = $redis->get($key);
    if ($cached !== false) {
        return json_decode($cached, true);
    }

    $result = $callback();
    $redis->setex($key, $ttl, json_encode($result));
    return $result;
}

// Использование
$popular = cache('articles:popular', function () use ($pdo) {
    return $pdo->query("
        SELECT id, title, views, created_at
        FROM article
        WHERE is_published = 1
        ORDER BY views DESC
        LIMIT 10
    ")->fetchAll();
}, 600);  // 10 минут</code></pre>

<h2>Миграция с индексами</h2>
<pre><code class="language-sql">-- database.sql — добавить после CREATE TABLE

-- Индексы для article
ALTER TABLE article ADD INDEX idx_is_published (is_published);
ALTER TABLE article ADD INDEX idx_user_id (user_id);
ALTER TABLE article ADD INDEX idx_created_at (created_at);
ALTER TABLE article ADD INDEX idx_views (views DESC);
ALTER TABLE article ADD FULLTEXT INDEX idx_search (title, content);

-- Составной для типичного запроса: WHERE is_published=1 ORDER BY created_at
ALTER TABLE article ADD INDEX idx_published_date (is_published, created_at);

-- Индекс для комментариев
ALTER TABLE comment ADD INDEX idx_article_id (article_id);

-- Проверить:
EXPLAIN SELECT title, views FROM article
WHERE is_published = 1 ORDER BY views DESC LIMIT 10;</code></pre>

<h2>CLI скрипт очистки</h2>
<pre><code class="language-php">#!/usr/bin/env php
&lt;?php
// scripts/cleanup.php
require_once __DIR__ . '/../config/config.php';

$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER, DB_PASSWORD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$redis = new Redis();
$redis->connect('redis', 6379); // имя сервиса в Docker

// 1. Старые записи логов
$stmt = $pdo->prepare("DELETE FROM logs WHERE created_at < ?");
$stmt->execute([date('Y-m-d', strtotime('-90 days'))]);
$deletedLogs = $stmt->rowCount();

// 2. Неопубликованные черновики старше года
$stmt = $pdo->prepare("DELETE FROM article WHERE is_published = 0 AND created_at < ?");
$stmt->execute([date('Y-m-d', strtotime('-1 year'))]);
$deletedDrafts = $stmt->rowCount();

// 3. Инвалидировать кэш
$redis->del('articles:popular');

echo date('Y-m-d H:i:s') . " Cleanup done: $deletedLogs logs, $deletedDrafts drafts removed" . PHP_EOL;</code></pre>

<h2>Crontab</h2>
<pre><code class="language-bash"># crontab -e

# Очистка каждый день в 03:00
0 3 * * * docker exec blog_app php /var/www/scripts/cleanup.php >> /var/log/cleanup.log 2>&1

# Дайджест каждое воскресенье в 09:00
0 9 * * 0 docker exec blog_app php /var/www/scripts/send-digest.php >> /var/log/digest.log 2>&1</code></pre>

<h2>🎓 Ты прошёл весь курс!</h2>
<div class="info-box tip">
    <div class="info-box-title">🏆 Полный список навыков Middle PHP разработчика</div>
    <ul>
        <li>✅ PHP синтаксис, типы, массивы, функции</li>
        <li>✅ HTTP, формы, сессии, загрузка файлов</li>
        <li>✅ MySQL + PDO, CRUD, JOIN, транзакции</li>
        <li>✅ ООП: классы, наследование, интерфейсы, трейты</li>
        <li>✅ Безопасность: XSS, SQL-инъекции, CSRF, хэширование</li>
        <li>✅ Composer, PSR, исключения, namespace</li>
        <li>✅ MVC, паттерны проектирования, чистый код</li>
        <li>✅ PHPUnit, моки, TDD</li>
        <li>✅ Laravel: роутинг, Eloquent, Blade, миграции</li>
        <li>✅ Redis и кэширование</li>
        <li>✅ CLI скрипты и Cron задачи</li>
        <li>✅ Docker для PHP</li>
        <li>✅ Индексы и оптимизация БД</li>
    </ul>
    <p><strong>Следующий шаг:</strong> найди Open Source Laravel проект на GitHub, сделай pull request. Это лучший способ перейти на Senior.</p>
</div>
HTML];
