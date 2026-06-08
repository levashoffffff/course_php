<?php return ['title' => 'Формы GET и POST', 'content' => <<<'HTML'
<h1>Формы GET и POST</h1>
<p>Формы — основной способ получать данные от пользователя в PHP.</p>

<h2>HTML форма</h2>
<pre><code class="language-html">&lt;form method="POST" action="/register"&gt;
    &lt;input type="text"     name="name"     placeholder="Имя" required&gt;
    &lt;input type="email"    name="email"    placeholder="Email" required&gt;
    &lt;input type="password" name="password" placeholder="Пароль" required&gt;
    &lt;button type="submit"&gt;Зарегистрироваться&lt;/button&gt;
&lt;/form&gt;</code></pre>

<h2>Обработка POST формы в PHP</h2>
<pre><code class="language-php">&lt;?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // Валидация
    $errors = [];
    if (empty($name))     $errors[] = "Имя обязательно";
    if (empty($email))    $errors[] = "Email обязателен";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный email";
    if (strlen($password) < 6) $errors[] = "Пароль минимум 6 символов";

    if (empty($errors)) {
        // Всё ок — сохраняем в БД
        echo "Регистрация успешна!";
    }
}
?&gt;</code></pre>

<h2>Паттерн PRG (Post/Redirect/Get)</h2>
<p>Главный паттерн работы с формами. Без него при обновлении страницы форма отправляется повторно:</p>

<pre><code class="language-php">&lt;?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $errors = [];

    if (empty($name)) $errors[] = "Имя обязательно";

    if (empty($errors)) {
        // Сохранить в БД...

        // Сохранить сообщение об успехе в сессию
        $_SESSION['flash'] = "Данные сохранены!";

        // Перенаправить (Redirect)
        header('Location: /profile');
        exit;
    }

    // Если ошибки — сохрани их в сессию и редиректни обратно
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $_POST; // старые значения формы
    header('Location: /register');
    exit;
}

// GET запрос — показываем форму
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old']    ?? [];
$flash  = $_SESSION['flash']  ?? null;

// Очищаем из сессии
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);
?&gt;

&lt;?php if ($flash): ?&gt;
    &lt;div class="success"&gt;&lt;?= htmlspecialchars($flash) ?&gt;&lt;/div&gt;
&lt;?php endif; ?&gt;

&lt;?php if ($errors): ?&gt;
    &lt;?php foreach ($errors as $e): ?&gt;
        &lt;div class="error"&gt;&lt;?= htmlspecialchars($e) ?&gt;&lt;/div&gt;
    &lt;?php endforeach; ?&gt;
&lt;?php endif; ?&gt;

&lt;form method="POST"&gt;
    &lt;!-- value сохраняется после ошибки --&gt;
    &lt;input type="text" name="name" value="&lt;?= htmlspecialchars($old['name'] ?? '') ?&gt;"&gt;
    &lt;button type="submit"&gt;Отправить&lt;/button&gt;
&lt;/form&gt;</code></pre>

<h2>Фильтрация и валидация</h2>
<pre><code class="language-php">// filter_var — встроенная фильтрация
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
// Вернёт email если валидный, иначе false

$url = filter_var($_POST['url'], FILTER_VALIDATE_URL);
$int = filter_var($_POST['age'], FILTER_VALIDATE_INT);

// Санитизация (очистка)
$clean = filter_var($_POST['text'], FILTER_SANITIZE_SPECIAL_CHARS);

// Всегда trim() — убираем пробелы по краям
$name = trim($_POST['name'] ?? '');

// htmlspecialchars при ВЫВОДЕ
echo htmlspecialchars($name);</code></pre>

<div class="info-box danger">
    <div class="info-box-title">🔴 Золотое правило</div>
    <p>Никогда не доверяй данным из <code>$_POST</code>, <code>$_GET</code>, <code>$_COOKIE</code>. Это данные от пользователя — всегда валидируй и санитизируй перед использованием.</p>
</div>

<h2>Разные типы полей формы</h2>
<pre><code class="language-php">// Checkbox — если не отмечен, ключа нет в $_POST
$isAgree = isset($_POST['agree']) ? 1 : 0;

// Select (множественный)
$selectedTags = $_POST['tags'] ?? []; // name="tags[]"

// Radio
$gender = $_POST['gender'] ?? 'unknown';

// Число в диапазоне
$rating = max(1, min(5, (int)($_POST['rating'] ?? 1)));</code></pre>
HTML];
