<?php return ['title' => 'Redis и кэширование', 'content' => <<<'HTML'
<h1>Redis и кэширование</h1>
<p>Redis — in-memory хранилище данных. Основное применение: кэш, сессии, очереди, счётчики. Запросы к Redis в 100–1000 раз быстрее запросов к MySQL.</p>

<h2>Установка и подключение</h2>
<pre><code class="language-bash"># Установка Redis (Ubuntu/Debian)
sudo apt install redis-server
sudo systemctl start redis

# Проверка
redis-cli ping  # → PONG

# PHP расширение
pecl install redis
# или через composer
composer require predis/predis</code></pre>

<pre><code class="language-php">// Подключение через phpredis (нативное расширение)
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

// Через predis (pure PHP)
$redis = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => '127.0.0.1',
    'port'   => 6379,
]);

// Через Laravel (в .env: CACHE_DRIVER=redis)
// Просто используем фасад Cache</code></pre>

<h2>Базовые операции</h2>
<pre><code class="language-php">// Строки
$redis->set('user:1:name', 'Artur');
$name = $redis->get('user:1:name');  // 'Artur'

// С временем жизни (TTL в секундах)
$redis->setex('session:abc123', 3600, json_encode($sessionData)); // 1 час
$redis->set('key', 'value', ['EX' => 3600]); // predis синтаксис

// Проверить существование
$redis->exists('user:1:name');  // 1 или 0

// Удалить
$redis->del('user:1:name');

// Инкремент/декремент (атомарно!)
$redis->incr('article:42:views');        // +1
$redis->incrby('article:42:views', 5);  // +5
$redis->decr('user:1:credits');

// Время жизни
$redis->ttl('session:abc123');  // оставшиеся секунды (-1 = бессрочно, -2 = не существует)</code></pre>

<h2>Паттерн кэширования</h2>
<pre><code class="language-php">function getPopularArticles(PDO $pdo, Redis $redis): array
{
    $cacheKey = 'articles:popular';

    // 1. Проверяем кэш
    $cached = $redis->get($cacheKey);
    if ($cached !== false) {
        return json_decode($cached, true);
    }

    // 2. Кэш пустой — идём в БД
    $stmt = $pdo->query("
        SELECT id, title, views
        FROM article
        WHERE is_published = 1
        ORDER BY views DESC
        LIMIT 10
    ");
    $articles = $stmt->fetchAll();

    // 3. Сохраняем в кэш на 10 минут
    $redis->setex($cacheKey, 600, json_encode($articles));

    return $articles;
}

// Инвалидация кэша при изменении данных
function updateArticle(PDO $pdo, Redis $redis, int $id, array $data): void
{
    // ... обновить в БД ...

    // Удалить устаревший кэш
    $redis->del('articles:popular');
    $redis->del("article:$id");
}</code></pre>

<h2>Laravel Cache — удобный API</h2>
<pre><code class="language-php">use Illuminate\Support\Facades\Cache;

// Положить в кэш на 10 минут
Cache::put('key', $value, now()->addMinutes(10));

// Получить или выполнить callback если нет
$articles = Cache::remember('articles:popular', 600, function () {
    return Article::published()->orderBy('views', 'desc')->take(10)->get();
});

// Получить или вернуть null
$value = Cache::get('key');
$value = Cache::get('key', 'default'); // с дефолтом

// Удалить
Cache::forget('articles:popular');

// Очистить весь кэш
Cache::flush();

// Навсегда (без TTL)
Cache::forever('settings', $settings);</code></pre>

<h2>Redis для счётчиков (атомарность)</h2>
<pre><code class="language-php">// Подсчёт просмотров без race condition
function incrementViews(Redis $redis, int $articleId): void
{
    $key = "article:$articleId:views";
    $views = $redis->incr($key);  // атомарно!

    // Каждые 100 просмотров — сохраняем в MySQL
    if ($views % 100 === 0) {
        // ... UPDATE article SET views = views + 100 ...
        $redis->set($key, 0); // сброс счётчика
    }
}

// Rate limiting — ограничение запросов
function checkRateLimit(Redis $redis, string $ip): bool
{
    $key = "rate_limit:$ip:" . date('YmdHi'); // ключ по минутам
    $count = $redis->incr($key);

    if ($count === 1) {
        $redis->expire($key, 60); // TTL 60 секунд
    }

    return $count <= 60; // max 60 запросов в минуту
}</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Что кэшировать</div>
    <ul>
        <li>✅ Тяжёлые SQL запросы (агрегаты, JOIN-ы)</li>
        <li>✅ Ответы внешних API</li>
        <li>✅ Конфигурации и настройки из БД</li>
        <li>✅ Популярные статьи, теги, категории</li>
        <li>❌ Данные конкретного пользователя (они меняются)</li>
        <li>❌ Форм-данные и результаты валидации</li>
    </ul>
</div>
HTML];
