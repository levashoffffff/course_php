<?php return ['title' => 'SQL-инъекции', 'content' => <<<'HTML'
<h1>SQL-инъекции</h1>
<p>SQL-инъекция позволяет атакующему вмешаться в SQL-запрос и получить/изменить/удалить данные в базе.</p>

<h2>Как работает атака</h2>
<pre><code class="language-php">// УЯЗВИМЫЙ КОД:
$id = $_GET['id']; // пользователь вводит: 1 OR 1=1
$sql = "SELECT * FROM article WHERE id = $id";
// Получится: SELECT * FROM article WHERE id = 1 OR 1=1
// Вернёт ВСЕ статьи!

// Другой пример — удаление данных:
// id = 1; DROP TABLE article; --
$sql = "SELECT * FROM article WHERE id = $id";
// SELECT * FROM article WHERE id = 1; DROP TABLE article; --
// База данных потеряна!</code></pre>

<h2>Защита — Prepared Statements</h2>
<pre><code class="language-php">// Всегда используй prepare + execute!
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

// PDO подставит $id как строку, не как часть SQL
// Даже если $id = "1; DROP TABLE article;" — запрос безопасен</code></pre>

<h2>Второй порядок инъекций</h2>
<p>Опасная ситуация — данные сохранены в БД "чистыми", но при чтении используются небезопасно:</p>
<pre><code class="language-php">// Пользователь зарегистрировался с именем: admin'--
// Имя сохранено в БД безопасно через prepared statement

// Позже — чтение и использование без prepare:
$username = $user['name']; // admin'--
$sql = "SELECT * FROM user WHERE name = '$username'";
// SELECT * FROM user WHERE name = 'admin'--'
// Комментарий -- отрезает остаток запроса!

// ВСЕГДА используй prepared statement даже для данных из БД</code></pre>

<h2>Динамические имена таблиц/колонок</h2>
<p>Prepared statements не работают для имён таблиц и колонок. Используй whitelist:</p>
<pre><code class="language-php">// Небезопасно:
$column = $_GET['sort']; // может быть: id; DROP TABLE user;--
$stmt = $pdo->query("SELECT * FROM article ORDER BY $column");

// Безопасно — whitelist допустимых значений:
$allowedColumns = ['title', 'views', 'createdAt'];
$column = in_array($_GET['sort'], $allowedColumns) ? $_GET['sort'] : 'createdAt';
$stmt = $pdo->query("SELECT * FROM article ORDER BY $column");</code></pre>

<h2>LIKE с параметрами</h2>
<pre><code class="language-php">// Пользователь ищет: %
// Без обработки вернёт все записи!
$search = $_GET['q'];

// Экранируй спецсимволы LIKE:
$search = str_replace(['%', '_', '\\'], ['\\%', '\\_', '\\\\'], $search);
$stmt = $pdo->prepare("SELECT * FROM article WHERE title LIKE ?");
$stmt->execute(["%$search%"]);</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Правило: всегда prepared statements</div>
    <p>Никогда не подставляй пользовательские данные прямо в строку SQL. Всегда <code>prepare()</code> + <code>execute([$params])</code> — это не просто "хорошая практика", это обязательное требование безопасности.</p>
</div>
HTML];
