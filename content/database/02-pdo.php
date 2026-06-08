<?php return ['title' => 'PDO — подключение к БД', 'content' => <<<'HTML'
<h1>PDO — подключение к базе данных</h1>
<p>PDO (PHP Data Objects) — стандартный способ работы с базами данных в PHP. Безопасный, гибкий, работает с разными СУБД.</p>

<h2>Подключение</h2>
<pre><code class="language-php">$dsn = "mysql:host=localhost;dbname=blog;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // ошибки как исключения
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // ассоциативные массивы
    PDO::ATTR_EMULATE_PREPARES   => false,                   // настоящие prepared statements
];

try {
    $pdo = new PDO($dsn, 'root', 'password', $options);
} catch (PDOException $e) {
    // В продакшне — логировать, не показывать пользователю!
    die("Ошибка подключения: " . $e->getMessage());
}</code></pre>

<h2>Простой запрос (без параметров)</h2>
<pre><code class="language-php">// query() — для запросов без пользовательских данных
$stmt = $pdo->query("SELECT * FROM article ORDER BY createdAt DESC");
$articles = $stmt->fetchAll(); // массив всех записей

// Одна запись
$stmt = $pdo->query("SELECT COUNT(*) as total FROM article");
$row  = $stmt->fetch();
echo $row['total']; // количество статей</code></pre>

<h2>Prepared Statements — безопасные запросы</h2>
<p>Когда в запрос подставляются данные от пользователя — ВСЕГДА используй prepare/execute:</p>
<pre><code class="language-php">// ПЛОХО — SQL-инъекция возможна!
$id  = $_GET['id'];
$sql = "SELECT * FROM article WHERE id = $id";

// ХОРОШО — prepare + execute
$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

// Именованные параметры (читаемее)
$stmt = $pdo->prepare("SELECT * FROM article WHERE userId = :userId AND isPublished = :pub");
$stmt->execute([':userId' => $userId, ':pub' => 1]);
$articles = $stmt->fetchAll();</code></pre>

<h2>Методы fetch</h2>
<pre><code class="language-php">$stmt = $pdo->prepare("SELECT * FROM article WHERE isPublished = 1");
$stmt->execute();

// fetch() — одна запись
$row = $stmt->fetch();
// ['id' => 1, 'title' => '...', ...]

// fetchAll() — все записи
$rows = $stmt->fetchAll();
// [['id' => 1, ...], ['id' => 2, ...], ...]

// fetchColumn() — одно значение
$count = $pdo->query("SELECT COUNT(*) FROM article")->fetchColumn();
echo $count; // 42</code></pre>

<h2>INSERT, UPDATE, DELETE</h2>
<pre><code class="language-php">// INSERT
$stmt = $pdo->prepare("INSERT INTO article (userId, title, content, createdAt) VALUES (?, ?, ?, NOW())");
$stmt->execute([$userId, $title, $content]);
$newId = $pdo->lastInsertId(); // ID только что созданной записи

// UPDATE
$stmt = $pdo->prepare("UPDATE article SET title = ?, content = ? WHERE id = ? AND userId = ?");
$stmt->execute([$title, $content, $id, $userId]);
$affected = $stmt->rowCount(); // кол-во изменённых строк

// DELETE
$stmt = $pdo->prepare("DELETE FROM article WHERE id = ?");
$stmt->execute([$id]);</code></pre>

<h2>Транзакции</h2>
<p>Транзакция — набор операций которые выполняются все или ни одна:</p>
<pre><code class="language-php">try {
    $pdo->beginTransaction();

    // Списать деньги с одного счёта
    $pdo->prepare("UPDATE account SET balance = balance - ? WHERE id = ?")->execute([500, $fromId]);

    // Зачислить на другой
    $pdo->prepare("UPDATE account SET balance = balance + ? WHERE id = ?")->execute([500, $toId]);

    $pdo->commit(); // Подтвердить
} catch (Exception $e) {
    $pdo->rollBack(); // Откатить все изменения
    throw $e;
}</code></pre>

<div class="info-box info">
    <div class="info-box-title">💡 rowCount() vs COUNT(*)</div>
    <p><code>rowCount()</code> — количество затронутых строк после UPDATE/DELETE. Для SELECT используй <code>COUNT(*)</code> запросом или <code>count($stmt->fetchAll())</code>.</p>
</div>
HTML];
