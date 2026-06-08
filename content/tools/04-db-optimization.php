<?php return ['title' => 'Индексы и оптимизация БД', 'content' => <<<'HTML'
<h1>Индексы и оптимизация БД</h1>
<p>Умение оптимизировать запросы — ключевой навык Middle-разработчика. Медленные запросы — самая частая причина тормозов в приложениях.</p>

<h2>Что такое индекс</h2>
<p>Индекс — отдельная структура данных (B-tree), которая ускоряет поиск. Без индекса MySQL читает <strong>все строки</strong> таблицы (Full Table Scan). С индексом — прыгает напрямую к нужным.</p>

<pre><code class="language-sql">-- БЕЗ индекса: MySQL читает 1 000 000 строк
SELECT * FROM article WHERE user_id = 42;

-- Создать индекс
CREATE INDEX idx_article_user_id ON article(user_id);

-- ПОСЛЕ индекса: MySQL читает только нужные строки
-- Скорость: секунды → миллисекунды</code></pre>

<h2>EXPLAIN — анализ запроса</h2>
<p>Команда <code>EXPLAIN</code> показывает план выполнения запроса — как MySQL собирается его выполнять:</p>

<pre><code class="language-sql">EXPLAIN SELECT a.title, u.name
FROM article a
JOIN user u ON a.user_id = u.id
WHERE a.is_published = 1
ORDER BY a.created_at DESC
LIMIT 10;</code></pre>

<pre><code class="language-sql">-- Результат EXPLAIN:
+----+-------+--------+---------+-------+------+-------------+
| id | type  | table  | key     | rows  | Extra                |
+----+-------+--------+---------+-------+------+-------------+
|  1 | ALL   | a      | NULL    | 50000 | Using filesort       | ← ПЛОХО!
|  1 | eq_ref| u      | PRIMARY | 1     |                      | ← хорошо
+----+-------+--------+---------+-------+------+-------------+

-- type = ALL → Full Table Scan, нет индекса
-- type = ref, eq_ref, index → индекс используется</code></pre>

<h2>Типы индексов</h2>
<pre><code class="language-sql">-- Обычный индекс (ускоряет WHERE и JOIN)
CREATE INDEX idx_user_id ON article(user_id);

-- Уникальный индекс (как UNIQUE constraint)
CREATE UNIQUE INDEX idx_email ON user(email);

-- Составной индекс (для запросов с несколькими колонками)
CREATE INDEX idx_user_published ON article(user_id, is_published);

-- Индекс для сортировки
CREATE INDEX idx_created_at ON article(created_at DESC);

-- Полнотекстовый (для LIKE поиска)
CREATE FULLTEXT INDEX idx_fulltext ON article(title, content);</code></pre>

<h2>N+1 проблема — самая частая ошибка</h2>
<pre><code class="language-php">// ПЛОХО: N+1 запросов
$articles = $pdo->query("SELECT * FROM article LIMIT 10")->fetchAll();

foreach ($articles as $article) {
    // Каждый раз отдельный запрос к БД!
    $user = $pdo->prepare("SELECT * FROM user WHERE id = ?")->execute([$article['user_id']]);
    echo $article['title'] . ' by ' . $user['name'];
}
// Итого: 1 + 10 = 11 запросов!</code></pre>

<pre><code class="language-sql">-- ХОРОШО: 1 запрос с JOIN
SELECT a.title, u.name
FROM article a
JOIN user u ON a.user_id = u.id
LIMIT 10;
-- Итого: 1 запрос!</code></pre>

<h2>Оптимизация конкретных запросов</h2>
<pre><code class="language-sql">-- ПЛОХО: LIKE с % в начале — индекс не работает!
SELECT * FROM article WHERE title LIKE '%laravel%';

-- ЛУЧШЕ: полнотекстовый поиск
SELECT * FROM article
WHERE MATCH(title, content) AGAINST('laravel' IN BOOLEAN MODE);

-- ПЛОХО: функция над индексированной колонкой — индекс не работает
SELECT * FROM article WHERE YEAR(created_at) = 2024;

-- ХОРОШО: диапазон
SELECT * FROM article
WHERE created_at >= '2024-01-01' AND created_at < '2025-01-01';

-- ПЛОХО: SELECT * — тянем лишние данные
SELECT * FROM article;

-- ХОРОШО: только нужные поля
SELECT id, title, created_at FROM article;

-- ПЛОХО: COUNT(*) по всей таблице
SELECT COUNT(*) FROM article WHERE is_published = 1;

-- Добавить индекс на is_published
CREATE INDEX idx_is_published ON article(is_published);</code></pre>

<h2>Медленные запросы — slow query log</h2>
<pre><code class="language-sql">-- Включить slow query log (в my.ini / my.cnf)
-- slow_query_log = 1
-- slow_query_log_file = /var/log/mysql/slow.log
-- long_query_time = 1  ← логировать запросы дольше 1 секунды

-- Или динамически:
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 1;

-- Посмотреть самые медленные запросы
-- mysqldumpslow -t 10 /var/log/mysql/slow.log</code></pre>

<h2>Пагинация — не используй OFFSET на больших данных</h2>
<pre><code class="language-sql">-- ПЛОХО: при page=1000 MySQL читает 10000 строк и выбрасывает первые 9990
SELECT * FROM article ORDER BY id DESC LIMIT 10 OFFSET 9990;

-- ХОРОШО: cursor-based пагинация
-- Берём ID последнего элемента предыдущей страницы
SELECT * FROM article
WHERE id < 9991      -- курсор
ORDER BY id DESC
LIMIT 10;</code></pre>

<h2>Транзакции и блокировки</h2>
<pre><code class="language-sql">-- Проверить размер таблиц
SELECT
    table_name,
    ROUND(data_length / 1024 / 1024, 2) AS data_MB,
    ROUND(index_length / 1024 / 1024, 2) AS index_MB,
    table_rows
FROM information_schema.tables
WHERE table_schema = 'blog'
ORDER BY data_length DESC;

-- Список индексов таблицы
SHOW INDEX FROM article;</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Правила оптимизации</div>
    <ol>
        <li>Сначала меряй (EXPLAIN, slow log), потом оптимизируй</li>
        <li>Индексы на колонки в WHERE, JOIN ON, ORDER BY</li>
        <li>Избегай функций над индексированными колонками</li>
        <li>Решай N+1 через JOIN или eager loading</li>
        <li>SELECT только нужные поля</li>
        <li>Кэшируй тяжёлые запросы в Redis</li>
    </ol>
</div>
HTML];
