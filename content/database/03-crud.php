<?php return ['title' => 'CRUD операции', 'content' => <<<'HTML'
<h1>CRUD операции</h1>
<p>CRUD — Create, Read, Update, Delete. Разберём полный цикл работы со статьями блога.</p>

<h2>Create — создание статьи</h2>
<pre><code class="language-php">// action/add.php
session_start();
$user = checkUser($pdo); // перенаправит на логин если не авторизован

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');

    if (strlen($title) < 3)    $errors[] = "Заголовок минимум 3 символа";
    if (strlen($content) < 10) $errors[] = "Текст минимум 10 символов";

    if (empty($errors)) {
        $img = null;
        if (!empty($_FILES['img']['name'])) {
            $img = upload($user['id']); // функция из helpers.php
        }

        $stmt = $pdo->prepare(
            "INSERT INTO article (userId, title, content, img, createdAt, isPublished)
             VALUES (?, ?, ?, ?, NOW(), 1)"
        );
        $stmt->execute([$user['id'], $title, $content, $img]);

        header('Location: /?act=articles');
        exit;
    }
}

require 'templates/add.php';</code></pre>

<h2>Read — чтение статей</h2>
<pre><code class="language-php">// action/articles.php — список статей с пагинацией
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

// Общее количество для пагинации
$total = (int)$pdo->query("SELECT COUNT(*) FROM article WHERE isPublished = 1")->fetchColumn();
$pages = ceil($total / $perPage);

// Статьи текущей страницы с именем автора
$stmt = $pdo->prepare("
    SELECT a.*, u.name AS authorName
    FROM article a
    JOIN user u ON a.userId = u.id
    WHERE a.isPublished = 1
    ORDER BY a.createdAt DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$perPage, $offset]);
$articles = $stmt->fetchAll();

require 'templates/articles.php';</code></pre>

<pre><code class="language-php">// action/view.php — просмотр одной статьи
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT a.*, u.name AS authorName FROM article a JOIN user u ON a.userId = u.id WHERE a.id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: /?act=articles');
    exit;
}

// Увеличить счётчик просмотров
$pdo->prepare("UPDATE article SET views = views + 1 WHERE id = ?")->execute([$id]);

// Комментарии
$stmt = $pdo->prepare("SELECT c.*, u.name FROM comment c LEFT JOIN user u ON c.userId = u.id WHERE c.articleId = ? AND c.isModerative = 0 ORDER BY c.createdAt");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

require 'templates/view.php';</code></pre>

<h2>Update — редактирование статьи</h2>
<pre><code class="language-php">// action/edit.php
$user    = checkUser($pdo);
$id      = (int)($_GET['id'] ?? 0);
$article = getUserArticle($pdo, $id, $user); // проверит что статья принадлежит юзеру

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');

    $img = $article['img']; // сохраняем старое изображение
    if (!empty($_FILES['img']['name'])) {
        $img = upload($user['id']); // загружаем новое
    }

    $stmt = $pdo->prepare("UPDATE article SET title = ?, content = ?, img = ? WHERE id = ?");
    $stmt->execute([$title, $content, $img, $id]);

    header('Location: /?act=view&id=' . $id);
    exit;
}

require 'templates/edit.php';</code></pre>

<h2>Delete — удаление статьи</h2>
<pre><code class="language-php">// action/delete.php
$user    = checkUser($pdo);
$id      = (int)($_GET['id'] ?? 0);
$article = getUserArticle($pdo, $id, $user);

// Удалить изображение с диска
if ($article['img']) {
    $imgPath = $_SERVER['DOCUMENT_ROOT'] . '/images/' . $article['img'];
    if (file_exists($imgPath)) {
        unlink($imgPath);
    }
}

// Удалить комментарии статьи
$pdo->prepare("DELETE FROM comment WHERE articleId = ?")->execute([$id]);

// Удалить статью
$pdo->prepare("DELETE FROM article WHERE id = ?")->execute([$id]);

header('Location: /?act=articles');
exit;</code></pre>

<div class="info-box tip">
    <div class="info-box-title">✅ Лучшая практика: soft delete</div>
    <p>Вместо физического удаления — добавь поле <code>deletedAt DATETIME DEFAULT NULL</code> и устанавливай дату. Тогда данные можно восстановить. Фильтруй в запросах: <code>WHERE deletedAt IS NULL</code>.</p>
</div>
HTML];
