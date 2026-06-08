<?php return ['title' => 'Связи между таблицами', 'content' => <<<'HTML'
<h1>Связи между таблицами</h1>
<p>Реляционные базы данных строятся на связях между таблицами. Понимание связей — ключ к правильному проектированию БД.</p>

<h2>Типы связей</h2>

<h3>One-to-Many (Один ко многим) — самая частая</h3>
<p>Один пользователь → много статей. Много статей → один пользователь.</p>
<pre><code class="language-sql">-- user
id | name
 1 | Артур
 2 | Иван

-- article
id | userId | title
 1 |      1 | PHP для начинающих
 2 |      1 | ООП в PHP
 3 |      2 | Laravel за 30 минут

-- Статьи с именем автора (JOIN)
SELECT a.title, u.name AS author
FROM article a
JOIN user u ON a.userId = u.id;</code></pre>

<h3>Many-to-Many (Многие ко многим)</h3>
<p>Статья может иметь много тегов. Тег может быть у многих статей.</p>
<pre><code class="language-sql">-- tag
id | name
 1 | PHP
 2 | MySQL
 3 | OOP

-- article_tag (промежуточная таблица)
articleId | tagId
        1 |     1   -- статья 1, тег PHP
        1 |     2   -- статья 1, тег MySQL
        2 |     1   -- статья 2, тег PHP
        2 |     3   -- статья 2, тег OOP

-- Теги статьи
SELECT t.name
FROM tag t
JOIN article_tag at ON t.id = at.tagId
WHERE at.articleId = 1;
-- PHP, MySQL</code></pre>

<h3>One-to-One (Один к одному)</h3>
<p>Пользователь и его профиль (расширенные данные):</p>
<pre><code class="language-sql">CREATE TABLE user_profile (
    userId     INT UNSIGNED PRIMARY KEY,
    avatar     VARCHAR(255),
    bio        TEXT,
    website    VARCHAR(255),
    FOREIGN KEY (userId) REFERENCES user(id)
);</code></pre>

<h2>Внешние ключи (Foreign Keys)</h2>
<pre><code class="language-sql">CREATE TABLE article (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    userId INT UNSIGNED NOT NULL,

    FOREIGN KEY (userId)
        REFERENCES user(id)
        ON DELETE CASCADE   -- удалить статьи при удалении пользователя
        ON UPDATE CASCADE   -- обновить userId если изменился
);</code></pre>

<h2>Сложные JOIN запросы</h2>
<pre><code class="language-php">// Статья + автор + количество комментариев + категория
$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.title,
        a.views,
        a.createdAt,
        u.name     AS authorName,
        c.name     AS categoryName,
        COUNT(cm.id) AS commentsCount
    FROM article a
    JOIN  user u     ON a.userId     = u.id
    LEFT JOIN category c  ON a.categoryId = c.id
    LEFT JOIN comment cm  ON a.id         = cm.articleId AND cm.isModerative = 0
    WHERE a.isPublished = 1
    GROUP BY a.id
    ORDER BY a.createdAt DESC
    LIMIT ?
");
$stmt->execute([$limit]);
$articles = $stmt->fetchAll();</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 INNER JOIN vs LEFT JOIN</div>
    <p><strong>INNER JOIN</strong> — вернёт только записи у которых есть совпадение в обеих таблицах. Статья без категории не попадёт в результат.<br>
    <strong>LEFT JOIN</strong> — вернёт все записи левой таблицы. Если у статьи нет категории — в поле categoryName будет NULL.</p>
</div>

<h2>Пагинация</h2>
<pre><code class="language-php">function paginate(PDO $pdo, string $table, int $page, int $perPage): array {
    $page   = max(1, $page);
    $offset = ($page - 1) * $perPage;

    $total = (int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    $pages = (int)ceil($total / $perPage);

    $stmt = $pdo->prepare("SELECT * FROM $table LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);
    $items = $stmt->fetchAll();

    return compact('items', 'total', 'pages', 'page');
}

// В шаблоне
['items' => $articles, 'pages' => $pages, 'page' => $currentPage] = paginate($pdo, 'article', $page, 10);

// Навигация
for ($p = 1; $p <= $pages; $p++) {
    $active = $p === $currentPage ? 'active' : '';
    echo "&lt;a href='?page=$p' class='$active'&gt;$p&lt;/a&gt;";
}</code></pre>
HTML];
