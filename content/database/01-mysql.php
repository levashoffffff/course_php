<?php return ['title' => 'MySQL — основы SQL', 'content' => <<<'HTML'
<h1>MySQL — основы SQL</h1>
<p>SQL (Structured Query Language) — язык для работы с базами данных. Знать его необходимо каждому backend-разработчику.</p>

<h2>Основные операции — CRUD</h2>
<p>CRUD = Create, Read, Update, Delete — четыре базовых операции с данными.</p>

<h3>CREATE — создание таблицы</h3>
<pre><code class="language-sql">CREATE TABLE article (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    userId     INT UNSIGNED NOT NULL,
    title      VARCHAR(255) NOT NULL,
    content    TEXT NOT NULL,
    views      INT DEFAULT 0,
    createdAt  DATETIME DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;</code></pre>

<h3>INSERT — добавление данных</h3>
<pre><code class="language-sql">-- Добавить одну запись
INSERT INTO article (userId, title, content, createdAt)
VALUES (1, 'Мой первый пост', 'Текст поста...', NOW());

-- Добавить несколько
INSERT INTO article (userId, title, content, createdAt) VALUES
    (1, 'Пост 1', 'Текст...', NOW()),
    (1, 'Пост 2', 'Текст...', NOW());</code></pre>

<h3>SELECT — чтение данных</h3>
<pre><code class="language-sql">-- Все статьи
SELECT * FROM article;

-- Только нужные поля
SELECT id, title, views FROM article;

-- С условием
SELECT * FROM article WHERE userId = 1;
SELECT * FROM article WHERE views > 100 AND isPublished = 1;

-- Сортировка
SELECT * FROM article ORDER BY createdAt DESC;  -- новые сначала
SELECT * FROM article ORDER BY views DESC;      -- популярные сначала

-- Ограничение количества
SELECT * FROM article LIMIT 10;
SELECT * FROM article LIMIT 10 OFFSET 20; -- с 21 по 30

-- Поиск по строке
SELECT * FROM article WHERE title LIKE '%php%';  -- содержит 'php'
SELECT * FROM article WHERE title LIKE 'php%';   -- начинается с 'php'</code></pre>

<h3>UPDATE — обновление данных</h3>
<pre><code class="language-sql">-- Обновить одну запись
UPDATE article SET title = 'Новый заголовок', views = 0 WHERE id = 5;

-- Увеличить счётчик
UPDATE article SET views = views + 1 WHERE id = 5;

-- Обновить несколько записей
UPDATE article SET isPublished = 0 WHERE userId = 3;</code></pre>

<div class="info-box danger">
    <div class="info-box-title">🔴 Всегда используй WHERE в UPDATE и DELETE!</div>
    <p><code>UPDATE article SET views = 0</code> без WHERE обнулит ВСЕ записи. Это распространённая и очень болезненная ошибка.</p>
</div>

<h3>DELETE — удаление данных</h3>
<pre><code class="language-sql">DELETE FROM article WHERE id = 5;
DELETE FROM article WHERE userId = 3 AND isPublished = 0;</code></pre>

<h2>JOIN — объединение таблиц</h2>
<pre><code class="language-sql">-- Получить статьи вместе с именем автора
SELECT
    a.id,
    a.title,
    a.views,
    u.name AS authorName,
    u.email
FROM article a
INNER JOIN user u ON a.userId = u.id
WHERE a.isPublished = 1
ORDER BY a.createdAt DESC
LIMIT 10;</code></pre>

<h2>Агрегатные функции</h2>
<pre><code class="language-sql">SELECT COUNT(*)       FROM article;                -- кол-во записей
SELECT COUNT(*)       FROM article WHERE userId=1; -- кол-во статей пользователя
SELECT SUM(views)     FROM article;                -- сумма просмотров
SELECT AVG(views)     FROM article;                -- среднее просмотров
SELECT MAX(views)     FROM article;                -- максимум
SELECT MIN(views)     FROM article;                -- минимум

-- GROUP BY — группировка
SELECT userId, COUNT(*) AS articleCount
FROM article
GROUP BY userId
ORDER BY articleCount DESC;</code></pre>

<h2>Индексы</h2>
<pre><code class="language-sql">-- Индекс ускоряет поиск по полю
ALTER TABLE article ADD INDEX idx_userId (userId);
ALTER TABLE article ADD INDEX idx_createdAt (createdAt);

-- Уникальный индекс
ALTER TABLE user ADD UNIQUE INDEX idx_email (email);</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Правило индексов</div>
    <p>Добавляй индексы на поля которые используешь в <code>WHERE</code>, <code>JOIN ON</code>, <code>ORDER BY</code>. Без индекса MySQL перебирает все строки таблицы — это медленно на больших данных.</p>
</div>
HTML];
